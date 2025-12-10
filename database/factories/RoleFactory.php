<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class RoleFactory extends Factory
{
    protected $model = \App\Models\Role::class;

    public function definition(): array
    {
        return [
            'name'  => 'role_' . Str::lower($this->faker->unique()->lexify('????')),
            'label' => $this->faker->words(2, true),
        ];
    }
}
