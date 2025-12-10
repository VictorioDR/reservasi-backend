<?php

namespace App\Providers;

use App\Models\Building;
use App\Models\Feedback;
use App\Models\Reservation;
use App\Policies\BuildingPolicy;
use App\Policies\FeedbackPolicy;
use App\Policies\ReservationPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     */
    protected $policies = [
        Feedback::class => FeedbackPolicy::class,
        Building::class => BuildingPolicy::class,
        Reservation::class => ReservationPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('admin-only', function ($user) {
            return $user->role?->name === 'admin';
        });
    }
}
