<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Which rooms are open for which dates (the database query in Room::availableBetween)
class AvailabilityTest extends TestCase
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

    // Books the room for March 9 to 12, 2027 with the status we pass in
    private function bookRoom(Room $room, string $status, $expiresAt = null)
    {
        $reservation = new Reservation();
        $reservation->guest_name = 'Test Guest';
        $reservation->status = $status;
        $reservation->expires_at = $expiresAt;
        $reservation->save();

        return $reservation->bookings()->create([
            'room_id' => $room->id,
            'check_in' => '2027-03-09',
            'check_out' => '2027-03-12',
            'guests' => 2,
            'total_price' => 420,
        ]);
    }

    public function test_room_with_no_bookings_is_open(): void
    {
        $room = $this->makeRoom();

        $this->assertTrue($room->isAvailable('2027-03-09', '2027-03-12'));
    }

    public function test_paid_booking_blocks_overlapping_dates(): void
    {
        $room = $this->makeRoom();
        $this->bookRoom($room, 'confirmed');

        $this->assertFalse($room->isAvailable('2027-03-10', '2027-03-14'));
    }

    public function test_guest_can_check_in_the_day_someone_else_checks_out(): void
    {
        $room = $this->makeRoom();
        $this->bookRoom($room, 'confirmed'); // they leave March 12

        $this->assertTrue($room->isAvailable('2027-03-12', '2027-03-14'));
    }

    public function test_unpaid_hold_blocks_until_it_runs_out(): void
    {
        $room = $this->makeRoom();
        $this->bookRoom($room, 'pending', now()->addMinutes(30));

        $this->assertFalse($room->isAvailable('2027-03-09', '2027-03-12'));
    }

    public function test_expired_hold_does_not_block(): void
    {
        $room = $this->makeRoom();
        $this->bookRoom($room, 'pending', now()->subMinutes(5));

        $this->assertTrue($room->isAvailable('2027-03-09', '2027-03-12'));
    }

    public function test_cancelled_room_does_not_block(): void
    {
        $room = $this->makeRoom();
        $booking = $this->bookRoom($room, 'confirmed');
        $booking->status = 'cancelled';
        $booking->save();

        $this->assertTrue($room->isAvailable('2027-03-09', '2027-03-12'));
    }

    public function test_room_blocked_for_repairs_is_not_open(): void
    {
        $room = $this->makeRoom();
        $room->blocks()->create([
            'start_date' => '2027-03-09',
            'end_date' => '2027-03-10',
            'reason' => 'Broken window',
        ]);

        $this->assertFalse($room->isAvailable('2027-03-09', '2027-03-12'));
    }
}
