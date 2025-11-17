<?php

namespace Tests\Unit\Models;

use App\Models\Room;
use App\Models\ScheduleException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleExceptionTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_belongs_to_a_room()
    {
        $room = Room::factory()->create();
        $exception = ScheduleException::factory()->create(['room_id' => $room->id]);

        $this->assertInstanceOf(Room::class, $exception->room);
    }
}
