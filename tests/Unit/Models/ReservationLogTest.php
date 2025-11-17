<?php

namespace Tests\Unit\Models;

use App\Models\Reservation;
use App\Models\ReservationLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationLogTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_belongs_to_reservation_and_actor()
    {
        $reservation = Reservation::factory()->create();
        $user = User::factory()->create();

        $log = ReservationLog::factory()->create([
            'reservation_id' => $reservation->id,
            'actor_id' => $user->id,
        ]);

        $this->assertInstanceOf(Reservation::class, $log->reservation);
        $this->assertInstanceOf(User::class, $log->actor);
    }
}
