<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\ScheduleTemplate;
use App\Models\Room;
use App\Models\Building;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class ScheduleTemplateControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_can_create_schedule_template()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);

        $payload = [
            'weekday' => 1,
            'start_time' => '08:00',
            'end_time' => '10:00',
            'label' => 'Jadwal Pagi',
        ];

        $response = $this->authPost("/api/admin/rooms/{$room->id}/schedule-templates", $payload);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'room_id'   => $room->id,
                'weekday'   => 1,
                'label'     => 'Jadwal Pagi',
            ]);
    }

    #[Test]
    public function it_can_update_schedule_template()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);
        $template = ScheduleTemplate::factory()->create(['room_id' => $room->id]);

        $payload = ['label' => 'Updated Label'];

        $response = $this->authPut("/api/admin/schedule-templates/{$template->id}", $payload);

        $response->assertStatus(200)
            ->assertJsonFragment(['label' => 'Updated Label']);

        $this->assertDatabaseHas('schedule_templates', [
            'id' => $template->id,
            'label' => 'Updated Label',
        ]);
    }

    #[Test]
    public function it_can_delete_template()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);
        $template = ScheduleTemplate::factory()->create(['room_id' => $room->id]);

        $response = $this->authDelete("/api/admin/schedule-templates/{$template->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Template deleted']);

        $this->assertDatabaseMissing('schedule_templates', [
            'id' => $template->id,
        ]);
    }
}
