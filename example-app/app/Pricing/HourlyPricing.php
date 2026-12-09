<?php

namespace App\Pricing;

class HourlyPricing extends BasePricing
{
    public function __construct()
    {
        parent::__construct(discountRate: 0.0);
    }
}