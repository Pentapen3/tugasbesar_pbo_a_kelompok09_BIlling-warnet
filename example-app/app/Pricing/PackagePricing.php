<?php

namespace App\Pricing;

class PackagePricing extends BasePricing
{
    public function __construct()
    {
        parent::__construct(discountRate: 0.10);
    }
}