<?php

namespace Tests\Unit\Models;

use App\Models\Building;
use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuildingTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_has_many_rooms()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);

        $this->assertTrue($building->rooms->contains($room));
    }

    /** @test */
    public function it_can_be_created_with_valid_data()
    {
        $data = [
            'name' => 'Gedung Test',
            'code' => 'GDT01',
            'address' => 'Jl. Contoh',
            'contact_phone' => '08123456789',
            'notes' => 'Catatan gedung',
        ];

        $building = Building::create($data);

        $this->assertDatabaseHas('buildings', ['name' => 'Gedung Test']);
    }
}
