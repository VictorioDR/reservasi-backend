<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\ScheduleTemplate;
use App\Models\ScheduleException;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = Room::all();

        foreach ($rooms as $room) {
            ScheduleTemplate::factory()->count(3)->create([
                'room_id' => $room->id
            ]);

            ScheduleException::factory()->count(2)->create([
                'room_id' => $room->id
            ]);
        }
    }
}
