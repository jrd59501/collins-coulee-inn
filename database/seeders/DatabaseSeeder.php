<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Test accounts. Every password is "password"
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::factory()->create([
            'name' => 'Front Desk',
            'email' => 'desk@example.com',
            'role' => 'front_desk',
        ]);

        User::factory()->create([
            'name' => 'Manager',
            'email' => 'manager@example.com',
            'role' => 'manager',
        ]);

        $this->call([
            RoomSeeder::class,
            ActivitySeeder::class,
            InnSetupSeeder::class,
            // Fake guests, bookings and reviews for the demo
            DemoSeeder::class,
        ]);
    }
}