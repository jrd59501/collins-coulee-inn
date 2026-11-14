<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // A test account so you don't have to register after every rebuild.
        // The factory sets the password to "password"
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Run the other seeders
        $this->call([
            RoomSeeder::class,
            ActivitySeeder::class,
        ]);
    }
}