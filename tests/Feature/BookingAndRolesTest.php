<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Booking a room, who can see what, and staff vs guest pages
class BookingAndRolesTest extends TestCase
{
    use RefreshDatabase;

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

    // Makes a staff account. role isn't fillable, so it's set by hand
    private function makeStaff(string $role): User
    {
        $user = User::factory()->create();
        $user->role = $role;
        $user->save();

        return $user;
    }

    // Dates two weeks out, Tuesday to Thursday, so the weekend price never kicks in
    private function dates(): array
    {
        $checkIn = now()->addWeeks(2)->next('Tuesday');

        return [
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkIn->copy()->addDays(2)->toDateString(),
            'guests' => 2,
        ];
    }

    public function test_logged_out_visitor_is_sent_to_login_from_the_cart(): void
    {
        $response = $this->get('/cart');

        $response->assertRedirect('/login');
    }

    public function test_guest_can_add_a_room_and_book_it(): void
    {
        $guest = User::factory()->create();
        $room = $this->makeRoom();

        // Add the room to the cart
        $this->actingAs($guest)
            ->post('/rooms/'.$room->id.'/cart', $this->dates())
            ->assertRedirect('/cart');

        // Book everything in the cart
        $response = $this->actingAs($guest)->post('/reservations');

        $reservation = Reservation::first();
        $response->assertRedirect('/reservations/'.$reservation->id);

        // It's held for 30 minutes and waiting on the deposit
        $this->assertEquals('pending', $reservation->status);
        $this->assertTrue($reservation->expires_at->isFuture());
        $this->assertEquals(280, $reservation->subtotal);   // 2 weeknights at $140
        $this->assertEquals(56, $reservation->deposit);     // 20% of 280
        $this->assertCount(1, $reservation->bookings);
    }

    public function test_cart_will_not_take_a_booked_room(): void
    {
        $room = $this->makeRoom();
        $first = User::factory()->create();
        $second = User::factory()->create();

        // First guest books it
        $this->actingAs($first)->post('/rooms/'.$room->id.'/cart', $this->dates());
        $this->actingAs($first)->post('/reservations');

        // Second guest tries the same dates
        $response = $this->actingAs($second)->post('/rooms/'.$room->id.'/cart', $this->dates());

        $response->assertSessionHasErrors('check_in');
    }

    public function test_cart_checks_the_guest_count(): void
    {
        $guest = User::factory()->create();
        $room = $this->makeRoom(); // sleeps 2

        $dates = $this->dates();
        $dates['guests'] = 5;

        $response = $this->actingAs($guest)->post('/rooms/'.$room->id.'/cart', $dates);

        $response->assertSessionHasErrors('guests');
    }

    public function test_guest_cannot_see_someone_elses_reservation(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $room = $this->makeRoom();

        $this->actingAs($owner)->post('/rooms/'.$room->id.'/cart', $this->dates());
        $this->actingAs($owner)->post('/reservations');
        $reservation = Reservation::first();

        $this->actingAs($stranger)
            ->get('/reservations/'.$reservation->id)
            ->assertForbidden();
    }

    public function test_guest_cannot_open_staff_pages(): void
    {
        $guest = User::factory()->create();

        $this->actingAs($guest)->get('/admin')->assertForbidden();
    }

    public function test_front_desk_can_open_the_front_desk(): void
    {
        $desk = $this->makeStaff('front_desk');

        $this->actingAs($desk)->get('/admin')->assertOk();
    }

    public function test_front_desk_cannot_open_manager_pages(): void
    {
        $desk = $this->makeStaff('front_desk');

        $this->actingAs($desk)->get('/admin/settings')->assertForbidden();
        $this->actingAs($desk)->get('/admin/staff')->assertForbidden();
    }

    public function test_manager_can_open_manager_pages(): void
    {
        $manager = $this->makeStaff('manager');

        $this->actingAs($manager)->get('/admin/settings')->assertOk();
    }

    public function test_staff_are_sent_to_the_front_desk_instead_of_the_cart(): void
    {
        $desk = $this->makeStaff('front_desk');

        $this->actingAs($desk)->get('/cart')->assertRedirect('/admin');
    }
}
