<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\Building;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class ReservationControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_can_list_reservations()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);
        Reservation::factory()->count(3)->create(['room_id' => $room->id]);

        $response = $this->authGet('/api/reservations');
        $response->assertStatus(200);
    }

    #[Test]
    public function it_can_create_reservation()
    {
        $building = \App\Models\Building::factory()->create();
        $room = \App\Models\Room::factory()->create(['building_id' => $building->id]);

        $payload = [
            'room_id' => $room->id,
            'start_at' => now()->addHour()->toDateTimeString(),
            'end_at' => now()->addHours(2)->toDateTimeString(),
            'title' => 'Kuliah',
            'notes' => 'Rapat dosen',
        ];

        $response = $this->authPost('/api/reservations', $payload);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'status',
            'message',
            'data' => [
                'id',
                'room_id',
                'user_id',
                'start_at',
                'end_at',
                'status',
                'title',
                'notes',
            ],
        ]);
    }

    #[Test]
    public function it_can_show_reservation()
    {
        $building = \App\Models\Building::factory()->create();
        $room = \App\Models\Room::factory()->create(['building_id' => $building->id]);
        $reservation = \App\Models\Reservation::factory()->create([
            'room_id' => $room->id,
            'user_id' => $this->user->id,
        ]);

        $response = $this->authGet("/api/reservations/{$reservation->id}");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'message',
            'data' => [
                'id',
                'room_id',
                'user_id',
                'start_at',
                'end_at',
                'status',
                'title',
                'notes',
            ],
        ]);
    }

    #[Test]
    public function it_can_update_reservation()
    {
        $reservation = \App\Models\Reservation::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'pending',
        ]);

        $payload = [
            'status' => 'approved',
            'notes' => 'Disetujui oleh admin',
        ];

        $response = $this->authPut("/api/reservations/{$reservation->id}", $payload);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'status' => true,
            'message' => 'Reservation updated successfully',
        ]);
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'approved',
            'notes' => 'Disetujui oleh admin',
        ]);
    }


    #[Test]
    public function it_can_delete_reservation()
    {
        $reservation = Reservation::factory()->create(['user_id' => $this->user->id]);
        $response = $this->authDelete("/api/reservations/{$reservation->id}");
        $response->assertStatus(200);
    }
}
