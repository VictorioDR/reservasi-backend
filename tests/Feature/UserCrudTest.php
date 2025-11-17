<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_users()
    {
        User::factory(3)->create();

        $response = $this->authGet('/api/users');

        $response->assertStatus(200)
            ->assertJsonStructure(['data']);
    }

    public function test_create_user()
    {
        $payload = [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password',
        ];

        $response = $this->authPost('/api/users', $payload);

        $response->assertStatus(201);
    }
}
