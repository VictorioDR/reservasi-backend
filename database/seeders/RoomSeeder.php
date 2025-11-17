<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        Room::factory()->count(10)->create([
            'building_id' => \App\Models\Building::inRandomOrder()->first()->id,
            'image' => 'rooms/default.png'
        ]);
    }
}
