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
            ],
            [
                'name' => 'Pheasant Hunt',
                'description' => 'A guided upland bird hunt across the inn\'s fields and nearby farmland. Montana hunting license required.',
                'price_per_person' => 175,
                'season' => 'Fall',
            ],
            [
                'name' => 'River Fishing Trip',
                'description' => 'Spend the day fishing for trout on the Teton River with a guide who knows the best spots.',
                'price_per_person' => 120,
                'season' => 'Spring to Fall',
            ],
            [
                'name' => 'Trap and Target Shooting',
                'description' => 'Try trap shooting and target practice at the inn\'s range, with all safety gear provided.',
                'price_per_person' => 60,
                'season' => 'Year-round',
            ],
            [
                'name' => 'Rocky Mountain Front Day Trip',
                'description' => 'A day trip west to the mountains for hiking, wildlife spotting, and big Montana views.',
                'price_per_person' => 95,
                'season' => 'Summer',
            ],
            [
                'name' => 'Farm and Barn Tour',
                'description' => 'See how a working Montana farm runs, from the barn and equipment to the animals.',
                'price_per_person' => 25,
                'season' => 'Year-round',
            ],
            [
                'name' => 'Small Town Bar Crawl',
                'description' => 'A shuttle to a few local bars in nearby small towns, so nobody has to drive. Drinks not included. Must be 21 or older.',
                'price_per_person' => 40,
                'season' => 'Year-round',
            ],
            [
                'name' => 'Snowmobile Tour',
                'description' => 'A guided snowmobile ride across snow-covered fields and trails.',
                'price_per_person' => 150,
                'season' => 'Winter',
            ],
        ];

        // Loop through the list and add each activity to the database
        foreach ($activities as $activity) {
            Activity::create($activity);
        }
    }
}