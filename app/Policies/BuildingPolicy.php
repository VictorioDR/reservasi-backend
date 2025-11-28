<?php

namespace App\Policies;

use App\Models\Building;
use App\Models\User;

class BuildingPolicy
{
    public function create(User $user)
    {
        return $user->role?->name === 'admin';
    }

    public function update(User $user, Building $building)
    {
        return $user->role?->name === 'admin';
    }

    public function delete(User $user, Building $building)
    {
        return $user->role?->name === 'admin';
    }
}
