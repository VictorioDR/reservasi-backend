<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    public function update(User $user, Reservation $reservation): bool
    {
        return $user->id === $reservation->user_id
            || $user->role?->name === 'admin';
    }

    public function delete(User $user, Reservation $reservation): bool
    {
        return $user->id === $reservation->user_id
            || $user->role?->name === 'admin';
    }
}

