<?php

namespace App\Providers;

use App\Events\ReservationCreated;
use App\Listeners\LogReservationCreated;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     */
    protected $listen = [
        ReservationCreated::class => [
            LogReservationCreated::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}
