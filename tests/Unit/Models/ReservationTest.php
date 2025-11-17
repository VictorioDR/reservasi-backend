<?php

namespace Tests\Unit\Models;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_belongs_to_user_and_room()
    {
        $user = User::factory()->create();
        $room = Room::factory()->create();

        $reservation = Reservation::factory()->create([
            'user_id' => $user->id,
            'room_id' => $room->id,
        ]);

        $this->assertInstanceOf(User::class, $reservation->user);
        $this->assertInstanceOf(Room::class, $reservation->room);
    }
}
