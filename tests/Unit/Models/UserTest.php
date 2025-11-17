<?php

namespace Tests\Unit\Models;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_has_role_relationship()
    {
        $role = Role::factory()->create();
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->assertEquals($role->id, $user->role_id);
    }

    /** @test */
    public function password_is_hashed_when_set()
    {
        $user = User::create([
            'name' => 'Hash Test',
            'email' => 'hash@test.com',
            'password' => 'secret',
        ]);

        $this->assertNotEquals('secret', $user->password);
    }
}
