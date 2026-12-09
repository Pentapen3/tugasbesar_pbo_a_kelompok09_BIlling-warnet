<?php

namespace App\Models;

use App\Enums\ComputerType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Computer extends Model
{
    protected $fillable = [
        'code',
        'name',
        'type',
        'hourly_rate',
        'is_available',
    ];

    protected $casts = [
        'type' => ComputerType::class,
        'hourly_rate' => 'integer',
        'is_available' => 'boolean',
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
