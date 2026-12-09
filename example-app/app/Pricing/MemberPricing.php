<?php

namespace App\Pricing;

use App\Models\Computer;
use App\Models\Customer;

class MemberPricing extends BasePricing
{
    public function __construct()
    {
        parent::__construct(discountRate: 0.15);
    }

    public function calculate(Computer $computer, Customer $customer, float $hours): int
    {
        $rate = $customer->is_member ? $this->discountRate : 0.0;
        $raw = $this->baseAmount($computer, $hours);

        return (int) round($raw * (1.0 - $rate));
    }
}