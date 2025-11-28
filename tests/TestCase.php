<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Artisan;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use App\Models\Role;
use App\Models\User;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected static bool $migrated = false;
    protected $user;
    protected $token;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'auth.defaults.guard' => 'api',
            'jwt.secret' => env('JWT_SECRET', 'your_jwt_secret_here'),
        ]);

        if (!static::$migrated) {
            Artisan::call('migrate:fresh');
            Artisan::call('db:seed', ['--class' => \Database\Seeders\RoleSeeder::class]);
            static::$migrated = true;
        }


        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['label' => 'Administrator']);
        Role::firstOrCreate(['name' => 'staff'], ['label' => 'Staff']);

        $this->user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Test',
                'password' => 'password', // mutator akan hash
                'role_id' => $adminRole->id,
                'is_active' => true,
            ]
        );

        $this->token = JWTAuth::fromUser($this->user);
    }

    protected function authGet($uri, array $headers = [])
    {
        return $this->getJson($uri, $this->withAuth($headers));
    }

    protected function authPost($uri, array $data = [], array $headers = [])
    {
        return $this->postJson($uri, $data, $this->withAuth($headers));
    }

    protected function authPut($uri, array $data = [], array $headers = [])
    {
        return $this->putJson($uri, $data, $this->withAuth($headers));
    }

    protected function authDelete($uri, array $data = [], array $headers = [])
    {
        return $this->deleteJson($uri, $data, $this->withAuth($headers));
    }

    protected function withAuth(array $headers = []): array
    {
        return array_merge([
            'Authorization' => "Bearer {$this->token}",
            'Accept' => 'application/json',
        ], $headers);
    }
}
