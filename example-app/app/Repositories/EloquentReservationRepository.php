<?php

namespace App\Repositories;

use App\Models\Reservation;
use App\Repositories\Contracts\ReservationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentReservationRepository implements ReservationRepositoryInterface
{
    public function allWithRelations(): Collection
    {
        return Reservation::with(['customer', 'computer'])->latest()->get();
    }

    public function create(array $attributes): Reservation
    {
        return Reservation::create($attributes);
    }
}