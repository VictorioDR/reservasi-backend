<?php

namespace Database\Factories;

use App\Models\ScheduleTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleTemplateFactory extends Factory
{
    protected $model = ScheduleTemplate::class;

    public function definition(): array
    {
        $startHour = $this->faker->numberBetween(7, 16);
        $endHour = $startHour + 2;

        return [
            'room_id' => fn() => \App\Models\Room::factory(),
            'weekday' => $this->faker->numberBetween(0, 6),
            'start_time' => sprintf('%02d:00:00', $startHour),
            'end_time' => sprintf('%02d:00:00', $endHour),
            'label' => $this->faker->words(2, true),
        ];
    }
}
