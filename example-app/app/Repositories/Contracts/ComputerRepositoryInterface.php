<?php

namespace App\Repositories\Contracts;

use App\Models\Computer;
use Illuminate\Database\Eloquent\Collection;

interface ComputerRepositoryInterface
{
    public function all(): Collection;

    public function findOrFail(int $id): Computer;

    public function setAvailability(Computer $computer, bool $available): Computer;
}