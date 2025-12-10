<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReservationFactory extends Factory
{
    public function definition(): array
    {
        $start = now()->addDays(1);
        $end = $start->copy()->addHours(2);

        return [
            'user_id' => User::factory(),
            'room_id' => Room::factory(),
            'start_at' => $start,
            'end_at' => $end,
            'status' => 'pending',
            'title' => $this->faker->sentence(3),
            'notes' => $this->faker->sentence(),
        ];
    }
}
