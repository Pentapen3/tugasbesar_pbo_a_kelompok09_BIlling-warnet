<?php

namespace App\Enums;

enum ComputerType: string
{
    case REGULAR = 'REGULAR';
    case VIP = 'VIP';
    case GAMING = 'GAMING';

    public function label(): string
    {
        return match ($this) {
            self::REGULAR => 'Komputer Reguler',
            self::VIP => 'Komputer VIP',
            self::GAMING => 'Komputer Gaming',
        };
    }

    public function codePrefix(): string
    {
        return match ($this) {
            self::REGULAR => 'PC',
            self::VIP => 'VIP',
            self::GAMING => 'GMG',
        };
    }

    public function multiplier(): float
    {
        return match ($this) {
            self::REGULAR => 1.0,
            self::VIP => 1.2,
            self::GAMING => 1.5,
        };
    }
}