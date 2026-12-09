<?php

namespace App\Providers;

use App\Repositories\Contracts\ComputerRepositoryInterface;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use App\Repositories\Contracts\ReservationRepositoryInterface;
use App\Repositories\EloquentComputerRepository;
use App\Repositories\EloquentCustomerRepository;
use App\Repositories\EloquentReservationRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ComputerRepositoryInterface::class, EloquentComputerRepository::class);
        $this->app->bind(CustomerRepositoryInterface::class, EloquentCustomerRepository::class);
        $this->app->bind(ReservationRepositoryInterface::class, EloquentReservationRepository::class);
    }

    public function boot(): void
    {
        //
    }
}