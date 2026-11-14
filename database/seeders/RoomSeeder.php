<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        // 5 basic one bed rooms: Room 101 to Room 105
        // The for loop runs 5 times, with $i going 1, 2, 3, 4, 5
        for ($i = 1; $i <= 5; $i++) {
            Room::create([
                'name' => 'Room 10'.$i,
                'type' => 'basic',
                'beds' => 1,
                'max_guests' => 2,
                'price_per_night' => 140,
                'description' => 'A cozy room with a queen bed, quilted bedding, and a window looking out over the wheat fields.',
            ]);
        }

        // 5 basic two bed rooms: Room 201 to Room 205
        for ($i = 1; $i <= 5; $i++) {
            Room::create([
                'name' => 'Room 20'.$i,
                'type' => 'basic',
                'beds' => 2,
                'max_guests' => 4,
                'price_per_night' => 160,
                'description' => 'Two queen beds, pine furniture, and plenty of room for a small family after a day outdoors.',
            ]);
        }

        // One bed suites
        Room::create([
            'name' => 'Pheasant Run Suite',
            'type' => 'suite',
            'beds' => 1,
            'max_guests' => 4,
            'price_per_night' => 240,
            'description' => 'A quiet suite with a king bed, a sitting room with a pull-out couch, and a view of the pheasant fields at sunrise.',
        ]);

        Room::create([
            'name' => 'Whitetail Hollow Suite',
            'type' => 'suite',
            'beds' => 1,
            'max_guests' => 4,
            'price_per_night' => 240,
            'description' => 'Tucked toward the coulee, with a king bed, a pull-out couch, and a porch where deer wander by in the evening.',
        ]);

        // Two bed suites
        Room::create([
            'name' => 'Elk Ridge Suite',
            'type' => 'suite',
            'beds' => 2,
            'max_guests' => 6,
            'price_per_night' => 260,
            'description' => 'A stone fireplace, two queen beds, and a pull-out couch, looking west toward the Rocky Mountain Front.',
        ]);

        Room::create([
            'name' => 'Grizzly Lodge Suite',
            'type' => 'suite',
            'beds' => 2,
            'max_guests' => 6,
            'price_per_night' => 260,
            'description' => 'The largest room at the inn, with log beams, two queen beds, a pull-out couch, and space for the whole family.',
        ]);
    }
}