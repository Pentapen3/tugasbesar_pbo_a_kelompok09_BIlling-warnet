<?php

namespace App\Pricing;

use App\Models\Computer;
use App\Models\Customer;

interface PricingStrategy
{
    public function calculate(Computer $computer, Customer $customer, float $hours): int;
}