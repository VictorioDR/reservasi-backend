<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FeedbackFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => $this->faker->randomElement(['suggestion', 'empty_class_report']),
            'message' => $this->faker->sentence(),
            'related_reservation_id' => null,
            'status' => 'new',
        ];
    }
}
