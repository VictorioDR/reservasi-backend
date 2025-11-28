<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\UsageReport;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\Building;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class UsageReportControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_can_list_usage_reports()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);
        $reservation = Reservation::factory()->create(['room_id' => $room->id]);
        UsageReport::factory()->count(2)->create(['reservation_id' => $reservation->id]);

        $response = $this->authGet('/api/admin/usage-reports');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'message',
            'data' => [
                '*' => [
                    'id',
                    'reservation_id',
                    'before_photo_path',
                    'after_photo_path',
                    'notes',
                    'status',
                ]
            ]
        ]);
    }

    #[Test]
    public function it_can_create_usage_report()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);
        $reservation = Reservation::factory()->create(['room_id' => $room->id]);

        $payload = [
            'reservation_id' => $reservation->id,
            'before_photo_path' => 'before.jpg',
            'after_photo_path' => 'after.jpg',
            'notes' => 'Selesai digunakan dengan baik',
            'status' => 'submitted',
        ];

        $response = $this->authPost('/api/admin/usage-reports', $payload);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'status',
            'message',
            'data' => [
                'id',
                'reservation_id',
                'before_photo_path',
                'after_photo_path',
                'notes',
                'status',
            ]
        ]);
    }

    #[Test]
    public function it_can_update_usage_report()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);
        $reservation = Reservation::factory()->create(['room_id' => $room->id]);
        $report = UsageReport::factory()->create(['reservation_id' => $reservation->id]);

        $payload = [
            'notes' => 'Perlu diperbaiki meja',
            'status' => 'action_required',
        ];

        $response = $this->authPut("/api/admin/usage-reports/{$report->id}", $payload);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'notes' => 'Perlu diperbaiki meja',
            'status' => 'action_required',
        ]);

        $response->assertJsonStructure([
            'status',
            'message',
            'data' => [
                'id',
                'reservation_id',
                'before_photo_path',
                'after_photo_path',
                'notes',
                'status',
            ]
        ]);
    }

    #[Test]
    public function it_can_delete_usage_report()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);
        $reservation = Reservation::factory()->create(['room_id' => $room->id]);
        $report = UsageReport::factory()->create(['reservation_id' => $reservation->id]);

        $response = $this->authDelete("/api/admin/usage-reports/{$report->id}");
        $response->assertStatus(200);
        $response->assertJson([
            'status' => true,
            'message' => 'Usage report deleted successfully'
        ]);

        $this->assertDatabaseMissing('usage_reports', ['id' => $report->id]);
    }

    #[Test]
    public function test_store_usage_report_with_base64_images()
    {
        $reservation = \App\Models\Reservation::factory()->create();

        $base64 = 'data:image/png;base64,' . base64_encode(random_bytes(10));

        $payload = [
            'reservation_id' => $reservation->id,
            'before_photo_path' => $base64,
            'after_photo_path' => $base64,
            'notes' => 'Condition OK',
            'status' => 'submitted',
        ];

        $response = $this->authPost('/api/admin/usage-reports', $payload);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['id','reservation_id','before_photo_path','after_photo_path']
            ]);
    }

}
