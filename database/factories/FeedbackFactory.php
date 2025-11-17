<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;

class FeedbackFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => $this->faker->randomElement(['suggestion', 'empty_class_report']),
            'message' => $this->faker->paragraph(),
            'related_reservation_id' => Reservation::factory(),
            'status' => 'new',
        ];
    }
}
