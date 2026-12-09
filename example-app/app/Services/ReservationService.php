<?php

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Exceptions\ComputerUnavailableException;
use App\Exceptions\InsufficientBalanceException;
use App\Exceptions\InvalidReservationTimeException;
use App\Models\Reservation;
use App\Pricing\HourlyPricing;
use App\Pricing\MemberPricing;
use App\Pricing\PackagePricing;
use App\Pricing\PricingStrategy;
use App\Repositories\Contracts\ComputerRepositoryInterface;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use App\Repositories\Contracts\ReservationRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReservationService
{
    public function __construct(
        private readonly CustomerRepositoryInterface $customerRepository,
        private readonly ComputerRepositoryInterface $computerRepository,
        private readonly ReservationRepositoryInterface $reservationRepository,
    ) {}

    public function createReservation(array $data): Reservation
    {
        $start = Carbon::parse($data['start_time']);
        $end = Carbon::parse($data['end_time']);

        if ($end->lessThanOrEqualTo($start)) {
            throw new InvalidReservationTimeException(
                (string) $data['start_time'],
                (string) $data['end_time']
            );
        }

        $minutes = $start->diffInMinutes($end);
        $hours = max(1.0, $minutes / 60.0);

        return DB::transaction(function () use ($data, $start, $end, $hours): Reservation {
            $customer = $this->customerRepository->findOrFail((int) $data['customer_id']);
            $computer = $this->computerRepository->findOrFail((int) $data['computer_id']);

            if (! $computer->is_available) {
                throw new ComputerUnavailableException(
                    $computer->id,
                    $computer->code
                );
            }

            $strategy = $this->resolveStrategy($data['pricing_type'] ?? 'HOURLY');
            $totalPrice = $strategy->calculate($computer, $customer, $hours);

            if ($customer->balance < $totalPrice) {
                throw new InsufficientBalanceException(
                    $customer->id,
                    $totalPrice,
                    (int) $customer->balance
                );
            }

            $this->customerRepository->deductBalance($customer, $totalPrice);
            $this->computerRepository->setAvailability($computer, false);

            $reservation = $this->reservationRepository->create([
                'customer_id' => $customer->id,
                'computer_id' => $computer->id,
                'start_time' => $start,
                'end_time' => $end,
                'pricing_type' => strtoupper((string) ($data['pricing_type'] ?? 'HOURLY')),
                'total_price' => $totalPrice,
                'status' => ReservationStatus::CONFIRMED->value,
            ]);

            return $reservation->load(['customer', 'computer']);
        });
    }

    private function resolveStrategy(string $type): PricingStrategy
    {
        return match (strtoupper($type)) {
            'MEMBER' => new MemberPricing(),
            'PACKAGE' => new PackagePricing(),
            default => new HourlyPricing(),
        };
    }
}