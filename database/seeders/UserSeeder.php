<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (!\App\Models\User::where('username', 'admin')->exists()) {
            User::firstOrCreate(
                ['email' => 'admin@example.com'],
                [
                    'username' => 'admin',
                    'name' => 'Administrator',
                    'password' => Hash::make('password'),
                    'role_id' => 1,
                    'phone' => '08123456789',
                    'is_active' => true,
                ]
            );
        }
    }
}
