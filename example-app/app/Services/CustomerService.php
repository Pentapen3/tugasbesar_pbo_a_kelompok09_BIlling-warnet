<?php

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Repositories\Contracts\ComputerRepositoryInterface;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CustomerService
{
    public function __construct(
        private readonly CustomerRepositoryInterface $customerRepository,
        private readonly ComputerRepositoryInterface $computerRepository,
    ) {}

    public function deleteCustomer(int $customerId): void
    {
        DB::transaction(function () use ($customerId): void {
            $customer = $this->customerRepository->findWithReservations($customerId);

            foreach ($customer->reservations as $reservation) {
                $status = ReservationStatus::tryFrom((string) $reservation->status->value);

                if ($status !== null && $status->isActive()) {
                    $computer = $this->computerRepository->findOrFail((int) $reservation->computer_id);
                    $this->computerRepository->setAvailability($computer, true);
                }
            }

            $this->customerRepository->delete($customer);
        });
    }
}
