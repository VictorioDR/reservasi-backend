<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Role;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = \App\Models\User::class;

    public function definition(): array
    {
        $role = Role::where('name', 'user')->first();
        if (! $role) {
            $role = Role::first();
        }
        if (! $role) {
            $role = Role::create([
                'name'  => 'user',
                'label' => 'Regular User',
            ]);
        }

        return [
            'username'  => 'user_' . Str::lower($this->faker->unique()->lexify('??????')),
            'name'      => $this->faker->name(),
            'email'     => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'  => bcrypt('password'),
            'remember_token' => Str::random(10),
            'role_id'   => $role->id,
            'is_active' => true,
        ];
    }
    public function admin()
    {
        return $this->state(function () {
            $adminRole = Role::where('name', 'admin')->first();
            if (! $adminRole) {
                $adminRole = Role::create([
                    'name' => 'admin',
                    'label' => 'Administrator',
                ]);
            }
            return [
                'role_id' => $adminRole->id,
            ];
        });
    }
}
