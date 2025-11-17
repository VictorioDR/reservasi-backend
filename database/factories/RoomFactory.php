<?php

namespace Database\Factories;

use App\Models\Building;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'building_id' => Building::factory(),
            'name' => $this->faker->word(),
            'code' => strtoupper($this->faker->bothify('RM-###')),
            'capacity' => $this->faker->numberBetween(10, 100),
            'facilities' => json_encode($this->faker->randomElements(['AC', 'LCD', 'Mic'], 2)),
            'description' => $this->faker->sentence(),
            'image' => 'rooms/default.png', // 👈 biar stabil di unit test
            'is_active' => true,
        ];
    }
}


