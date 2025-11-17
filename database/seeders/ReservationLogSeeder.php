<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReservationLog;

class ReservationLogSeeder extends Seeder
{
    public function run(): void
    {
        ReservationLog::factory()->count(20)->create();
    }
}
