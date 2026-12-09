<?php

namespace App\Pricing;

use App\Models\Computer;
use App\Models\Customer;

abstract class BasePricing implements PricingStrategy
{
    public function __construct(
        protected readonly float $discountRate = 0.0
    ) {}

    protected function baseAmount(Computer $computer, float $hours): float
    {
        return $computer->hourly_rate * $hours;
    }

    public function calculate(Computer $computer, Customer $customer, float $hours): int
    {
        $raw = $this->baseAmount($computer, $hours);
        $discounted = $raw * (1.0 - $this->discountRate);

        return (int) round($discounted);
    }
}