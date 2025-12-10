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
        Role::firstOrCreate(['name' => 'user'], ['label' => 'Regular User']);

        $this->user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Test',
                'password' => 'password',
                'role_id' => $adminRole->id,
                'is_active' => true,
            ]
        );

        $this->token = JWTAuth::fromUser($this->user);
    }

    protected function authGet($url)
    {
        $adminRole = Role::where('name', 'admin')->first();
        $user = User::factory()->create(['role_id' => $adminRole->id]);
        $token = auth()->login($user);

        return $this->withHeaders([
            'Authorization' => "Bearer $token",
            'Accept' => 'application/json',
        ])->getJson($url);
    }

    protected function authPost($url, $data = [])
    {
        $adminRole = Role::where('name', 'admin')->first();
        $user = User::factory()->create(['role_id' => $adminRole->id]);
        $token = auth()->login($user);

        return $this->withHeaders([
            'Authorization' => "Bearer $token",
            'Accept' => 'application/json',
        ])->postJson($url, $data);
    }

    protected function authPut($url, $data = [])
    {
        $adminRole = Role::where('name', 'admin')->first();
        $user = User::factory()->create(['role_id' => $adminRole->id]);
        $token = auth()->login($user);

        return $this->withHeaders([
            'Authorization' => "Bearer $token",
            'Accept' => 'application/json',
        ])->putJson($url, $data);
    }

    protected function authDelete($url)
    {
        $adminRole = Role::where('name', 'admin')->first();
        $user = User::factory()->create(['role_id' => $adminRole->id]);
        $token = auth()->login($user);

        return $this->withHeaders([
            'Authorization' => "Bearer $token",
            'Accept' => 'application/json',
        ])->deleteJson($url);
    }
}
