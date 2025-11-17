<?php

namespace Database\Factories;

use App\Models\ScheduleException;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleExceptionFactory extends Factory
{
    protected $model = ScheduleException::class;

    public function definition(): array
    {
        return [
            'room_id' => fn() => \App\Models\Room::factory(),
            'date' => $this->faker->dateTimeBetween('+1 day', '+30 days')->format('Y-m-d'),
            'type' => $this->faker->randomElement(['holiday', 'maintenance', 'other']),
            'reason' => $this->faker->sentence(),
        ];
    }
}
