<?php

namespace Tests\Unit;

use App\Enums\ComputerType;
use App\Enums\ReservationStatus;
use App\Exceptions\ComputerUnavailableException;
use App\Exceptions\InsufficientBalanceException;
use App\Exceptions\InvalidReservationTimeException;
use App\Models\Computer;
use App\Models\Customer;
use App\Models\Reservation;
use App\Pricing\HourlyPricing;
use App\Pricing\MemberPricing;
use App\Pricing\PackagePricing;
use App\Repositories\Contracts\ComputerRepositoryInterface;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use App\Repositories\Contracts\ReservationRepositoryInterface;
use App\Services\ReservationService;
use Illuminate\Database\Eloquent\Collection;
use Tests\TestCase;

class WarnetDomainTest extends TestCase
{
    private function makeService(
        Customer $customer,
        Computer $computer,
        array &$savedAttributes = []
    ): ReservationService {
        $customerRepo = new class($customer) implements CustomerRepositoryInterface {
            public function __construct(private Customer $customer) {}
            public function all(): Collection { return new Collection([$this->customer]); }
            public function findWithReservations(int $id): Customer { return $this->customer; }
            public function findOrFail(int $id): Customer { return $this->customer; }
            public function create(array $attributes): Customer { return $this->customer; }
            public function deductBalance(Customer $customer, int $amount): Customer {
                $customer->balance = (int) $customer->balance - $amount;
                return $customer;
            }
            public function delete(Customer $customer): void {}
        };

        $computerRepo = new class($computer) implements ComputerRepositoryInterface {
            public function __construct(private Computer $computer) {}
            public function all(): Collection { return new Collection([$this->computer]); }
            public function findOrFail(int $id): Computer { return $this->computer; }
            public function setAvailability(Computer $computer, bool $available): Computer {
                $computer->is_available = $available;
                return $computer;
            }
        };

        $reservationRepo = new class($savedAttributes, $customer, $computer) implements ReservationRepositoryInterface {
            public function __construct(
                private array &$savedAttributes,
                private Customer $customer,
                private Computer $computer
            ) {}
            public function allWithRelations(): Collection { return new Collection(); }
            public function create(array $attributes): Reservation {
                $this->savedAttributes = $attributes;
                $r = new Reservation($attributes);
                $r->setRelation('customer', $this->customer);
                $r->setRelation('computer', $this->computer);
                return $r;
            }
        };

        return new ReservationService($customerRepo, $computerRepo, $reservationRepo);
    }

    public function test_1_computer_type_enum_has_behavior(): void
    {
        $this->assertSame('GMG', ComputerType::GAMING->codePrefix());
        $this->assertSame(1.5, ComputerType::GAMING->multiplier());
        $this->assertSame('Komputer VIP', ComputerType::VIP->label());
    }

    public function test_2_reservation_status_enum_transitions(): void
    {
        $this->assertTrue(ReservationStatus::CONFIRMED->isActive());
        $this->assertTrue(ReservationStatus::CONFIRMED->canTransitionTo(ReservationStatus::COMPLETED));
        $this->assertFalse(ReservationStatus::COMPLETED->canTransitionTo(ReservationStatus::CANCELLED));
    }

    public function test_3_hourly_pricing_calculates_exact_amount(): void
    {
        $computer = new Computer(['hourly_rate' => 5000]);
        $customer = new Customer(['is_member' => false]);
        $pricing = new HourlyPricing();

        $this->assertSame(15000, $pricing->calculate($computer, $customer, 3));
    }

    public function test_4_member_pricing_applies_fifteen_percent_discount_for_member(): void
    {
        $computer = new Computer(['hourly_rate' => 10000]);
        $member = new Customer(['is_member' => true]);
        $nonMember = new Customer(['is_member' => false]);
        $pricing = new MemberPricing();

        $this->assertSame(17000, $pricing->calculate($computer, $member, 2));
        $this->assertSame(20000, $pricing->calculate($computer, $nonMember, 2));
    }

    public function test_5_package_pricing_applies_ten_percent_discount(): void
    {
        $computer = new Computer(['hourly_rate' => 10000]);
        $customer = new Customer(['is_member' => false]);
        $pricing = new PackagePricing();

        $this->assertSame(18000, $pricing->calculate($computer, $customer, 2));
    }

    public function test_6_invalid_time_throws_custom_exception_with_context(): void
    {
        $customer = new Customer(['id' => 1, 'balance' => 100000, 'is_member' => false]);
        $computer = new Computer(['id' => 1, 'code' => 'PC-01', 'hourly_rate' => 5000, 'is_available' => true]);
        $service = $this->makeService($customer, $computer);

        try {
            $service->createReservation([
                'customer_id' => 1,
                'computer_id' => 1,
                'start_time' => '2026-12-08 14:00:00',
                'end_time' => '2026-12-08 12:00:00',
                'pricing_type' => 'HOURLY',
            ]);
            $this->fail('Expected InvalidReservationTimeException');
        } catch (InvalidReservationTimeException $e) {
            $this->assertSame('2026-12-08 14:00:00', $e->contextData()['start_time']);
        }
    }

    public function test_7_unavailable_computer_throws_custom_exception_with_context(): void
    {
        $customer = new Customer(['balance' => 100000, 'is_member' => false]);
        $customer->id = 1;

        $computer = new Computer(['code' => 'PC-03', 'hourly_rate' => 5000, 'is_available' => false]);
        $computer->id = 3;

        $service = $this->makeService($customer, $computer);

        try {
            $service->createReservation([
                'customer_id' => 1,
                'computer_id' => 3,
                'start_time' => '2026-12-08 10:00:00',
                'end_time' => '2026-12-08 12:00:00',
                'pricing_type' => 'HOURLY',
            ]);
            $this->fail('Expected ComputerUnavailableException');
        } catch (ComputerUnavailableException $e) {
            $this->assertSame(3, $e->contextData()['computer_id']);
            $this->assertSame('PC-03', $e->contextData()['computer_code']);
        }
    }

    public function test_8_insufficient_balance_throws_custom_exception_with_context(): void
    {
        $customer = new Customer(['balance' => 5000, 'is_member' => false]);
        $customer->id = 1;

        $computer = new Computer(['code' => 'PC-01', 'hourly_rate' => 5000, 'is_available' => true]);
        $computer->id = 1;

        $service = $this->makeService($customer, $computer);

        try {
            $service->createReservation([
                'customer_id' => 1,
                'computer_id' => 1,
                'start_time' => '2026-12-08 10:00:00',
                'end_time' => '2026-12-08 12:00:00',
                'pricing_type' => 'HOURLY',
            ]);
            $this->fail('Expected InsufficientBalanceException');
        } catch (InsufficientBalanceException $e) {
            $this->assertSame(10000, $e->contextData()['required_amount']);
            $this->assertSame(5000, $e->contextData()['shortage']);
        }
    }
}