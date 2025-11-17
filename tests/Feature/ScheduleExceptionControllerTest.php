<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\ScheduleException;
use App\Models\Room;
use App\Models\Building;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class ScheduleExceptionControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_can_create_an_exception()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);

        $payload = [
            'date' => now()->addDays(3)->toDateString(),
            'type' => 'maintenance',
            'reason' => 'AC maintenance',
        ];

        $response = $this->authPost("/api/admin/rooms/{$room->id}/schedule-exceptions", $payload);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'id',
                'room_id',
                'date',
                'type',
                'reason',
                'created_at',
                'updated_at',
            ]);

        $this->assertDatabaseHas('schedule_exceptions', [
            'room_id' => $room->id,
            'type' => 'maintenance',
        ]);
    }

    #[Test]
    public function it_fails_validation_with_invalid_data()
    {
        $response = $this->authPost("/api/admin/rooms/9999/schedule-exceptions", [
            'date' => 'invalid-date',
            'type' => 'wrong_type',
            'reason' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['date', 'type']);
    }

    #[Test]
    public function it_can_delete_an_exception()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);
        $exception = ScheduleException::factory()->create(['room_id' => $room->id]);

        $response = $this->authDelete("/api/admin/schedule-exceptions/{$exception->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Exception deleted']);

        $this->assertDatabaseMissing('schedule_exceptions', [
            'id' => $exception->id,
        ]);
    }
}
