<?php

namespace Database\Factories;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReservationLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'reservation_id' => Reservation::factory(),
            'actor_id'       => User::factory(),
            'action'         => $this->faker->randomElement(['created', 'approved', 'cancelled']),
            'notes'          => $this->faker->sentence(),
        ];
    }
}
