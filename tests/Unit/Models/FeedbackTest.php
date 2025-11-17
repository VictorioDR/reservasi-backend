<?php

namespace Tests\Unit\Models;

use App\Models\Feedback;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedbackTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_belongs_to_user_and_reservation()
    {
        $user = User::factory()->create();
        $reservation = Reservation::factory()->create();

        $feedback = Feedback::factory()->create([
            'user_id' => $user->id,
            'related_reservation_id' => $reservation->id,
        ]);

        $this->assertInstanceOf(User::class, $feedback->user);
        $this->assertInstanceOf(Reservation::class, $feedback->reservation);
    }
}
