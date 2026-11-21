<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\ActivitySeeder;
use Database\Seeders\DemoSeeder;
use Database\Seeders\InnSetupSeeder;
use Database\Seeders\RoomSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Makes sure the fake demo bookings load and show up at the front desk
class DemoDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_bookings_load_and_show_at_the_front_desk(): void
    {
        $this->seed([RoomSeeder::class, ActivitySeeder::class, InnSetupSeeder::class, DemoSeeder::class]);

        $this->assertEquals(11, Reservation::count());
        $this->assertEquals(3, Review::count());

        $desk = User::factory()->create();
        $desk->role = 'front_desk';
        $desk->save();

        $response = $this->actingAs($desk)->get('/admin');

        $response->assertOk();
        $response->assertSee('Mark Ellison');   // arriving today
        $response->assertSee('Tom Harrigan');   // checked in
    }

    public function test_demo_data_only_gets_added_once(): void
    {
        $this->seed([RoomSeeder::class, ActivitySeeder::class, InnSetupSeeder::class, DemoSeeder::class]);
        $this->seed(DemoSeeder::class);

        $this->assertEquals(11, Reservation::count());
    }
}
