<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run(): void
    {
        $seeders = [
            RoleSeeder::class,
            UserSeeder::class,
            BuildingSeeder::class,
            RoomSeeder::class,
            FeedbackSeeder::class,
            ReservationSeeder::class,
            ReservationLogSeeder::class,
            UsageReportSeeder::class,
        ];

        if (!app()->environment('testing')) {
            $seeders[] = ScheduleSeeder::class;
        }

        $this->call($seeders);
    }
}

