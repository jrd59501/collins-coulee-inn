<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        // Each item in this list is one activity
        $activities = [
            [
                'name' => '4 Wheeler Tour',
                'description' => 'Ride the farm roads and coulees on a guided ATV tour, with stops to look out over the wheat fields.',
                'price_per_person' => 85,
                'season' => 'Spring to Fall',
                'book_online' => true,
                'start_times' => ['09:00', '13:00'],
                'duration_minutes' => 120,
                'capacity' => 6,
                'contact_phone' => null,
            ],
            [
                'name' => 'Pheasant Hunt',
                'description' => 'A guided upland bird hunt across the inn\'s fields and nearby farmland. Montana hunting license required.',
                'price_per_person' => 175,
                'season' => 'Fall',
                'book_online' => true,
                'start_times' => ['07:00'],
                'duration_minutes' => 240,
                'capacity' => 4,
                'contact_phone' => null,
            ],
            [
                'name' => 'River Fishing Trip',
                'description' => 'Spend the day fishing for trout on the Teton River with a guide who knows the best spots.',
                'price_per_person' => 120,
                'season' => 'Spring to Fall',
                'book_online' => true,
                'start_times' => ['07:00', '13:00'],
                'duration_minutes' => 240,
                'capacity' => 4,
                'contact_phone' => null,
            ],
            [
                'name' => 'Trap and Target Shooting',
                'description' => 'Try trap shooting and target practice at the inn\'s range, with all safety gear provided.',
                'price_per_person' => 60,
                'season' => 'Year-round',
                'book_online' => true,
                'start_times' => ['10:00', '14:00'],
                'duration_minutes' => 90,
                'capacity' => 8,
                'contact_phone' => null,
            ],
            [
                'name' => 'Rocky Mountain Front Day Trip',
                'description' => 'A day trip west to the mountains for hiking, wildlife spotting, and big Montana views.',
                'price_per_person' => 95,
                'season' => 'Summer',
                'book_online' => false,
                'start_times' => null,
                'duration_minutes' => null,
                'capacity' => null,
                'contact_phone' => '(406) 555-0142',
            ],
            [
                'name' => 'Farm and Barn Tour',
                'description' => 'See how a working Montana farm runs, from the barn and equipment to the animals.',
                'price_per_person' => 25,
                'season' => 'Year-round',
                'book_online' => true,
                'start_times' => ['10:00', '15:00'],
                'duration_minutes' => 60,
                'capacity' => 12,
                'contact_phone' => null,
            ],
            [
                'name' => 'Small Town Bar Crawl',
                'description' => 'A shuttle to a few local bars in nearby small towns, so nobody has to drive. Drinks not included. Must be 21 or older.',
                'price_per_person' => 40,
                'season' => 'Year-round',
                'book_online' => false,
                'start_times' => null,
                'duration_minutes' => null,
                'capacity' => null,
                'contact_phone' => '(406) 555-0100',
            ],
            [
                'name' => 'Snowmobile Tour',
                'description' => 'A guided snowmobile ride across snow-covered fields and trails.',
                'price_per_person' => 150,
                'season' => 'Winter',
                'book_online' => true,
                'start_times' => ['10:00'],
                'duration_minutes' => 180,
                'capacity' => 6,
                'contact_phone' => null,
            ],
            [
                'name' => 'Self-Guided Hunting Access',
                'description' => 'Hunt marked sections of the property. A valid Montana hunting license is required. Ask the front desk for the property map, rules, and to set up a guide.',
                'price_per_person' => 0,
                'season' => 'Fall',
                'book_online' => false,
                'start_times' => null,
                'duration_minutes' => null,
                'capacity' => null,
                'contact_phone' => '(406) 555-0100',
            ],
            [
                'name' => 'Sunset Tractor Ride',
                'description' => 'Ride in the wagon behind the old tractor around the wheat fields and out to the coulee as the sun goes down.',
                'price_per_person' => 30,
                'season' => 'Summer to Fall',
                'book_online' => true,
                'start_times' => ['19:00'],
                'duration_minutes' => 60,
                'capacity' => 12,
                'contact_phone' => null,
            ],
        ];

        // Loop through the list and add each activity to the database
        foreach ($activities as $activity) {
            Activity::create($activity);
        }
    }
}