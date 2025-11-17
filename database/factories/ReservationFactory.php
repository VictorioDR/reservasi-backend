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
        $end = $start->clone()->addHours(2);
        $room = Room::inRandomOrder()->first() ?? Room::factory()->create();
        $user = User::inRandomOrder()->first() ?? User::factory()->create();

        return [
            'user_id' => $user->id,
            'room_id' => $room->id,
            'start_at' => $start,
            'end_at' => $end,
            'status' => 'pending',
            'title' => $this->faker->sentence(3),
            'notes' => $this->faker->sentence(),
        ];
    }
}
