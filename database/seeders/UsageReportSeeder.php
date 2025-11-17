<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UsageReport;

class UsageReportSeeder extends Seeder
{
    public function run(): void
    {
        UsageReport::factory()->count(10)->create();
    }
}
