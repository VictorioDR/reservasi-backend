<?php

namespace Tests\Unit\Models;

use App\Models\Building;
use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_belongs_to_a_building()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);

        $this->assertInstanceOf(Building::class, $room->building);
    }

    /** @test */
    public function it_can_have_facilities_as_array()
    {
        $room = Room::factory()->create(['facilities' => ['AC', 'Projector']]);

        $this->assertIsArray($room->facilities);
        $this->assertEquals(['AC', 'Projector'], $room->facilities);
    }
}
