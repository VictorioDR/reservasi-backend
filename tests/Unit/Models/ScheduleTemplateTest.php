<?php

namespace Tests\Unit\Models;

use App\Models\Room;
use App\Models\ScheduleTemplate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleTemplateTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_belongs_to_a_room()
    {
        $room = Room::factory()->create();
        $template = ScheduleTemplate::factory()->create(['room_id' => $room->id]);

        $this->assertInstanceOf(Room::class, $template->room);
    }
}
