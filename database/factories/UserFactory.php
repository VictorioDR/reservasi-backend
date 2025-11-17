<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Role;

class UserFactory extends Factory
{
    public function definition(): array
    {
        $roleId = null;
        try {
            $role = Role::first() ?? Role::create([
                'name' => 'user',
                'label' => 'Regular User',
            ]);
            $roleId = $role->id;
        } catch (\Exception $e) {}

        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'remember_token' => \Illuminate\Support\Str::random(10),
            'role_id' => $roleId,
            'is_active' => true,
        ];
    }

}
