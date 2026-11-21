<?php

namespace Tests\Feature;

use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// The date search on the rooms page (form validation)
class RoomSearchTest extends TestCase
{
    use RefreshDatabase;

    // Makes one simple room to search for
    private function makeRoom(): Room
    {
        return Room::create([
            'name' => 'Room 101',
            'type' => 'basic',
            'beds' => 1,
            'max_guests' => 2,
            'price_per_night' => 140,
            'description' => 'A test room.',
            'is_active' => true,
        ]);
    }

    public function test_rooms_page_lists_rooms(): void
    {
        $this->makeRoom();

        $response = $this->get('/rooms');

        $response->assertOk();
        $response->assertSee('Room 101');
    }

    public function test_check_out_must_be_after_check_in(): void
    {
        $response = $this->get('/rooms?'.http_build_query([
            'check_in' => now()->addDays(10)->toDateString(),
            'check_out' => now()->addDays(8)->toDateString(),
            'guests' => 2,
        ]));

        $response->assertSessionHasErrors('check_out');
    }

    public function test_check_in_cannot_be_in_the_past(): void
    {
        $response = $this->get('/rooms?'.http_build_query([
            'check_in' => now()->subDays(2)->toDateString(),
            'check_out' => now()->addDays(2)->toDateString(),
            'guests' => 2,
        ]));

        $response->assertSessionHasErrors('check_in');
    }

    public function test_longest_stay_is_30_nights(): void
    {
        $response = $this->get('/rooms?'.http_build_query([
            'check_in' => now()->addDays(5)->toDateString(),
            'check_out' => now()->addDays(40)->toDateString(),
            'guests' => 2,
        ]));

        $response->assertSessionHasErrors('check_out');
    }

    public function test_guests_must_be_between_1_and_6(): void
    {
        $response = $this->get('/rooms?'.http_build_query([
            'check_in' => now()->addDays(5)->toDateString(),
            'check_out' => now()->addDays(7)->toDateString(),
            'guests' => 9,
        ]));

        $response->assertSessionHasErrors('guests');
    }

    public function test_good_search_shows_open_rooms(): void
    {
        $this->makeRoom();

        $response = $this->get('/rooms?'.http_build_query([
            'check_in' => now()->addDays(5)->toDateString(),
            'check_out' => now()->addDays(7)->toDateString(),
            'guests' => 2,
        ]));

        $response->assertOk();
        $response->assertSessionHasNoErrors();
        $response->assertSee('Room 101');
    }

    public function test_room_too_small_for_the_group_is_hidden(): void
    {
        $this->makeRoom(); // sleeps 2

        $response = $this->get('/rooms?'.http_build_query([
            'check_in' => now()->addDays(5)->toDateString(),
            'check_out' => now()->addDays(7)->toDateString(),
            'guests' => 4,
        ]));

        $response->assertDontSee('Room 101');
    }
}
