<?php

namespace Database\Factories;

use App\Models\UsageReport;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;

class UsageReportFactory extends Factory
{
    protected $model = UsageReport::class;

    public function definition(): array
    {
        return [
            'reservation_id' => Reservation::factory(),
            'before_photo_path' => 'usage_reports/before.png',
            'after_photo_path' => 'usage_reports/after.png',
            'notes' => $this->faker->sentence(),
            'status' => 'submitted',
        ];
    }
}
