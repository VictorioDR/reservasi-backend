<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BuildingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'code' => 'GD-' . strtoupper($this->faker->unique()->bothify('??###')),
            'address' => $this->faker->address(),
            'contact_phone' => $this->faker->phoneNumber(),
            'notes' => $this->faker->sentence(),
        ];
    }
}
