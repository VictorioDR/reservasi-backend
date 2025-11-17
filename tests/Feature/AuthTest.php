<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use App\Models\User;

class AuthTest extends TestCase
{
    #[Test]
    public function test_register_returns_token(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Admin User',
            'email' => 'admin123@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        if ($response->getStatusCode() === 500) {
            dump($response->json());
        }

        $response->assertStatus(201)
            ->assertJsonStructure(['status', 'message', 'user', 'token']);
    }

    #[Test]
    public function test_login_returns_token(): void
    {
        User::factory()->create([
            'email' => 'loginuser@example.com',
            'password' => 'password',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'loginuser@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'message', 'user', 'token']);
    }
}
