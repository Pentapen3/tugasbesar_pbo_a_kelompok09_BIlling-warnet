<?php

namespace App\Repositories\Contracts;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Collection;

interface CustomerRepositoryInterface
{
    public function all(): Collection;

    public function findWithReservations(int $id): Customer;

    public function findOrFail(int $id): Customer;

    public function create(array $attributes): Customer;

    public function deductBalance(Customer $customer, int $amount): Customer;

    public function delete(Customer $customer): void;
}