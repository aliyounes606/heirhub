<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\BidServiceInterface;
use App\Services\BidService;
use App\Contracts\AuthServiceInterface;
use App\Services\AuthService;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(BidServiceInterface::class, BidService::class);
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

