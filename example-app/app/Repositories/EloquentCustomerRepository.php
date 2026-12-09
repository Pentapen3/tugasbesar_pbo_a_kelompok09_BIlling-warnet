<?php

namespace App\Repositories;

use App\Models\Customer;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentCustomerRepository implements CustomerRepositoryInterface
{
    public function all(): Collection
    {
        return Customer::orderBy('id')->get();
    }

    public function findWithReservations(int $id): Customer
    {
        return Customer::with('reservations')->findOrFail($id);
    }

    public function findOrFail(int $id): Customer
    {
        return Customer::findOrFail($id);
    }

    public function create(array $attributes): Customer
    {
        return Customer::create($attributes);
    }

    public function deductBalance(Customer $customer, int $amount): Customer
    {
        $customer->decrement('balance', $amount);

        return $customer->fresh();
    }

    public function delete(Customer $customer): void
    {
        $customer->delete();
    }
}