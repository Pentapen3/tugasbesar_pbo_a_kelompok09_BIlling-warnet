<?php

namespace App\Repositories;

use App\Models\Computer;
use App\Repositories\Contracts\ComputerRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentComputerRepository implements ComputerRepositoryInterface
{
    public function all(): Collection
    {
        return Computer::orderBy('id')->get();
    }

    public function findOrFail(int $id): Computer
    {
        return Computer::findOrFail($id);
    }

    public function setAvailability(Computer $computer, bool $available): Computer
    {
        $computer->update(['is_available' => $available]);

        return $computer->fresh();
    }
}