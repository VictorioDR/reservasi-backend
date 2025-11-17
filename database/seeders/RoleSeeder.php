<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['id' => 1, 'name' => 'admin', 'label' => 'Administrator','created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'staff', 'label' => 'Petugas','created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'user', 'label' => 'Pengguna Biasa', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
