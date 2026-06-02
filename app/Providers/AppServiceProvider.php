<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\ContactoRepositoryInterface;
use App\Interfaces\ContactoServiceInterface;
use App\Repositories\ContactoRepository;
use App\Services\ContactoService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            ContactoRepositoryInterface::class,
            ContactoRepository::class
        );

        $this->app->bind(
            ContactoServiceInterface::class,
            ContactoService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
