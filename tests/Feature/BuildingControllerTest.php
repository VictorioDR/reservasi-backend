<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Room;
use App\Models\Building;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use PHPUnit\Framework\Attributes\Test;

class BuildingControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $token;

    protected function setUp(): void
    {
        parent::setUp();
        $user = User::first() ?? User::factory()->create();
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
    public function it_can_list_buildings()
    {
        Building::factory()->count(3)->create();

        $response = $this->authJson('GET', '/api/buildings');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => ['id', 'name', 'address']
                ]
            ]);
    }

    #[Test]
    public function it_can_create_building_with_image()
    {
        $base64Image = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVQYV2NkYGD4DwABBAEAqKJH8wAAAABJRU5ErkJggg==';

        $payload = [
            'name' => 'Gedung Baru',
            'address' => 'Jl. Melati',
            'image' => $base64Image,
        ];

        $response = $this->authJson('POST', '/api/buildings', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'status' => true,
                'message' => 'Building created successfully'
            ])
            ->assertJsonFragment(['name' => 'Gedung Baru']);
    }

    #[Test]
    public function it_can_show_building_detail()
    {
        $building = Building::factory()->create();

        $response = $this->authJson('GET', "/api/buildings/{$building->id}");

        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $building->id,
                'name' => $building->name,
            ]);
    }

    #[Test]
    public function it_can_update_building()
    {
        $building = Building::factory()->create(['name' => 'Old']);

        $payload = ['name' => 'Updated Building'];

        $response = $this->authJson('PUT', "/api/buildings/{$building->id}", $payload);

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Updated Building']);
    }

    #[Test]
    public function it_can_delete_building_and_related_rooms()
    {
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id]);

        $response = $this->authJson('DELETE', "/api/buildings/{$building->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Building deleted successfully']);

        $this->assertDatabaseMissing('buildings', ['id' => $building->id]);
        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }

    #[Test]
    public function it_can_create_building_with_base64_image()
    {
        $base64Image = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVQYV2NkYGD4DwABBAEAqKJH8wAAAABJRU5ErkJggg==';

        $payload = [
            'name' => 'Gedung Base64',
            'image' => $base64Image,
        ];

        $response = $this->authJson('POST', '/api/buildings', $payload);

        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'Gedung Base64']);
    }
}
