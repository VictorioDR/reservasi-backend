<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Room;
use App\Models\Building;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Database\Seeders\UserSeeder;
use PHPUnit\Framework\Attributes\Test;
use Database\Seeders\DatabaseSeeder;

class RoomControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $token;

    protected function setUp(): void
    {
        parent::setUp();
        $user = User::first();
        $this->token = auth()->login($user);
        Storage::fake('public');
    }

    protected function authJson($method, $uri, array $data = [], array $headers = [])
    {
        $headers = array_merge([
            'Authorization' => 'Bearer ' . $this->token,
        ], $headers);

        return $this->json($method, $uri, $data, $headers);
    }


    #[Test]
    public function it_can_list_rooms()
    {
        $building = Building::factory()->create();
        Room::factory()->count(3)->create(['building_id' => $building->id]);

        $response = $this->authJson('GET', '/api/rooms');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'capacity',
                        'image_url',
                        'is_active',
                        'building' => [
                            'id',
                            'name'
                        ]
                    ]
                ]
            ]);
    }

    #[Test]
    public function it_can_create_room()
    {
        $building = Building::factory()->create();

        $payload = [
            'building_id' => $building->id,
            'name' => 'Ruang Multimedia',
            'capacity' => 50,
            'is_active' => true,
        ];

        $response = $this->authJson('POST', '/api/rooms', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'status' => true,
                'message' => 'Room created successfully',
            ])
            ->assertJsonFragment(['name' => 'Ruang Multimedia']);
    }

    #[Test]
    public function it_can_update_room()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);

        $payload = [
            'building_id' => $building->id,
            'name' => 'Ruang Updated',
            'capacity' => 80,
        ];

        $response = $this->authJson('PUT', "/api/rooms/{$room->id}", $payload);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'Room updated successfully',
            ])
            ->assertJsonFragment(['name' => 'Ruang Updated']);
    }

    #[Test]
    public function it_can_delete_room()
    {
        $room = Room::factory()->create();

        $response = $this->authJson('DELETE', "/api/rooms/{$room->id}");

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'Room deleted successfully'
            ]);
    }

    #[Test]
    public function it_can_create_room_with_base64_image()
    {
        $building = Building::factory()->create();

        $base64Image = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVQYV2NkYGD4DwABBAEAqKJH8wAAAABJRU5ErkJggg==';

        $payload = [
            'building_id' => $building->id,
            'name' => 'Ruang Base64',
            'capacity' => 20,
            'image' => $base64Image,
        ];

        $response = $this->authJson('POST', '/api/rooms', $payload);

        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'Ruang Base64']);
    }
}
