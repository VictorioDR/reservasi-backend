<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Reservation;
use App\Models\ReservationLog;
use App\Models\Room;
use App\Models\Building;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\Test;

class ReservationLogControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(); // untuk Auth::id()
    }

    #[Test]
    public function it_can_list_reservation_logs()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);
        $reservation = Reservation::factory()->create(['room_id' => $room->id, 'user_id' => $this->user->id]);

        ReservationLog::factory()->count(2)->create([
            'reservation_id' => $reservation->id,
            'actor_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user, 'api')->getJson('/api/reservation-logs');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'message',
            'data' => [
                '*' => [
                    'id',
                    'reservation_id',
                    'action',
                    'notes',
                    'actor' => [
                        'id',
                        'name'
                    ],
                    'reservation' => [
                        'id',
                        'title'
                    ],
                    'created_at',
                    'updated_at'
                ]
            ]
        ]);
    }

    #[Test]
    public function it_can_create_reservation_log()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);
        $reservation = Reservation::factory()->create([
            'room_id' => $room->id,
            'user_id' => $this->user->id
        ]);

        $payload = [
            'reservation_id' => $reservation->id,
            'action' => 'approved',
            'notes' => 'Approved by admin'
        ];

        $response = $this->actingAs($this->user, 'api')->postJson('/api/reservation-logs', $payload);

        $response->assertStatus(201);
        $response->assertJsonFragment(['message' => 'Log created']);
        $this->assertDatabaseHas('reservation_logs', [
            'reservation_id' => $reservation->id,
            'action' => 'approved',
            'actor_id' => $this->user->id
        ]);
    }

    #[Test]
    public function it_can_update_reservation_log()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);
        $reservation = Reservation::factory()->create([
            'room_id' => $room->id,
            'user_id' => $this->user->id
        ]);

        $log = ReservationLog::factory()->create([
            'reservation_id' => $reservation->id,
            'actor_id' => $this->user->id,
            'action' => 'created',
        ]);

        $updateData = [
            'action' => 'cancelled',
            'notes' => 'User cancelled manually'
        ];

        $response = $this->actingAs($this->user, 'api')->putJson("/api/reservation-logs/{$log->id}", $updateData);

        $response->assertStatus(200);
        $response->assertJsonFragment(['message' => 'Reservation log updated']);
        $this->assertDatabaseHas('reservation_logs', [
            'id' => $log->id,
            'action' => 'cancelled'
        ]);
    }

    #[Test]
    public function it_can_delete_reservation_log()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);
        $reservation = Reservation::factory()->create([
            'room_id' => $room->id,
            'user_id' => $this->user->id
        ]);

        $log = ReservationLog::factory()->create([
            'reservation_id' => $reservation->id,
            'actor_id' => $this->user->id
        ]);

        $response = $this->actingAs($this->user, 'api')->deleteJson("/api/reservation-logs/{$log->id}");

        $response->assertStatus(200);
        $response->assertJsonFragment(['message' => 'Reservation log deleted successfully']);
        $this->assertDatabaseMissing('reservation_logs', ['id' => $log->id]);
    }
}
