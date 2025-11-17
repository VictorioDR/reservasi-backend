<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Fix Laravel Maintenance binding for tests
        $this->app->bind(
            \Illuminate\Contracts\Foundation\MaintenanceMode::class,
            \Illuminate\Foundation\FileBasedMaintenanceMode::class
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
