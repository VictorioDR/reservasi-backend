<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run(): void
    {if (!app()->environment('testing')) {
        $this->call(ScheduleSeeder::class);
    }

        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            BuildingSeeder::class,
            RoomSeeder::class,
            FeedbackSeeder::class,
            ScheduleSeeder::class,
            ReservationSeeder::class,
            ReservationLogSeeder::class,
            UsageReportSeeder::class,

        ]);
    }
}
