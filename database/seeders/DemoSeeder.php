<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\ActivityBooking;
use App\Models\Charge;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Room;
use App\Models\User;
use App\Services\BookingCanceller;
use App\Services\PriceCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

// Fake guests, bookings, payments and reviews so the front desk, reports
// and activity pages have something to show in the demo.
// Every date is counted from today, so it always looks current when it's added.
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Already added once? Don't add it all again
        if (Reservation::where('notes', 'Sample booking')->exists()) {
            return;
        }

        // CHECKED IN: leaves today, so she shows under departures
        $ava = $this->makeStay('Ava Larsen', 'ava.larsen@example.test', 'checked_in', [
            ['Room 102', -2, 2, 2],
        ]);
        $this->addActivity($ava, 'Farm and Barn Tour', -1, '10:00', 2);
        $this->addCharge($ava, 'Early check-in', 25);
        $this->pay($ava, 'full', 'card');
        $this->review('Ava Larsen', 'Farm and Barn Tour', 5, 'The kids loved the round barn. Our guide knew the history of every building on the place.');

        // ARRIVING TODAY: paid the deposit online, still owes the rest at the desk
        $mark = $this->makeStay('Mark Ellison', 'mark.ellison@example.test', 'confirmed', [
            ['Room 201', 0, 2, 3],
        ]);
        $this->pay($mark, 'deposit', 'card');

        // ARRIVING TODAY: paid in full, ready to check in
        $dana = $this->makeStay('Dana Whitfield', 'dana.whitfield@example.test', 'confirmed', [
            ['Pheasant Run Suite', 0, 3, 2],
        ]);
        $this->pay($dana, 'full', 'card');

        // CHECKED IN: family in the big suite with a tour tomorrow (tour not paid yet)
        $tom = $this->makeStay('Tom Harrigan', 'tom.harrigan@example.test', 'checked_in', [
            ['Grizzly Lodge Suite', -1, 3, 5],
        ]);
        $this->pay($tom, 'full', 'card');
        $this->addActivity($tom, '4 Wheeler Tour', 1, '09:00', 4);

        // COMING UP: two rooms and a hunt
        $ruth = $this->makeStay('Ruth Ames', 'ruth.ames@example.test', 'confirmed', [
            ['Room 103', 7, 2, 2],
            ['Room 104', 7, 2, 2],
        ]);
        $this->addActivity($ruth, 'Pheasant Hunt', 8, '07:00', 2);
        $this->pay($ruth, 'deposit', 'card');

        $kelly = $this->makeStay('Kelly Brandt', 'kelly.brandt@example.test', 'confirmed', [
            ['Elk Ridge Suite', 21, 4, 4],
        ]);
        $this->pay($kelly, 'deposit', 'card');

        // PHONE BOOKING: no account, the desk took the deposit in cash
        $bill = $this->makeStay('Bill Hagen', null, 'confirmed', [
            ['Room 203', 5, 2, 2],
        ], '(406) 555-0142');
        $this->pay($bill, 'deposit', 'cash');

        // PAST STAYS with reviews (only guests who did an activity can review it)
        $jim = $this->makeStay('Jim Sorensen', 'jim.sorensen@example.test', 'checked_out', [
            ['Room 105', -30, 3, 1],
        ]);
        $this->addActivity($jim, 'Pheasant Hunt', -29, '07:00', 1);
        $this->pay($jim, 'full', 'card');
        $this->review('Jim Sorensen', 'Pheasant Hunt', 5, 'Good dogs and plenty of birds. Coffee was on before sunup. I\'ll be back next fall.');

        $cora = $this->makeStay('Cora Nyquist', 'cora.nyquist@example.test', 'checked_out', [
            ['Room 202', -14, 2, 2],
        ]);
        $this->addActivity($cora, 'River Fishing Trip', -13, '07:00', 2);
        $this->pay($cora, 'full', 'card');
        $this->review('Cora Nyquist', 'River Fishing Trip', 4, 'Caught a few nice trout. It was cold out on the water, so bring layers.');

        // CANCELLED early, so the whole deposit came back
        $lisa = $this->makeStay('Lisa Moen', 'lisa.moen@example.test', 'confirmed', [
            ['Room 204', 10, 2, 2],
        ]);
        $this->pay($lisa, 'deposit', 'card');
        $this->cancel($lisa);

        // NO-SHOW yesterday: the inn kept the deposit
        $greg = $this->makeStay('Greg Paulsen', 'greg.paulsen@example.test', 'confirmed', [
            ['Room 205', -1, 2, 2],
        ]);
        $this->pay($greg, 'deposit', 'card');
        $greg->status = 'no_show';
        $greg->total = $greg->amountPaid();
        $greg->save();

        // MAINTENANCE: one room out right now, one old repair that's done
        Room::where('name', 'Room 101')->first()->blocks()->create([
            'start_date' => today()->toDateString(),
            'end_date' => today()->addDays(2)->toDateString(),
            'reason' => 'Heater not working. Part ordered.',
        ]);

        $oldFix = Room::where('name', 'Room 202')->first()->blocks()->create([
            'start_date' => today()->subDays(20)->toDateString(),
            'end_date' => today()->subDays(19)->toDateString(),
            'reason' => 'Bathroom sink leaking.',
        ]);
        $oldFix->fixed_at = today()->subDays(19);
        $oldFix->fixed_note = 'Replaced the trap under the sink.';
        $oldFix->save();
    }

    // Makes a guest (or a phone guest with no account) and their reservation.
    // Each room is: [room name, days from today, nights, guests]
    private function makeStay(string $name, ?string $email, string $status, array $rooms, ?string $phone = null): Reservation
    {
        $user = null;

        if ($email) {
            // Random password, since nobody logs in as these fake guests
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make(Str::random(40)),
            ]);
        }

        $reservation = new Reservation();
        $reservation->user_id = $user ? $user->id : null;
        $reservation->guest_name = $name;
        $reservation->guest_email = $email;
        $reservation->guest_phone = $phone;
        $reservation->notes = 'Sample booking';
        $reservation->status = $status;
        $reservation->save();

        $calculator = new PriceCalculator();

        foreach ($rooms as $item) {
            $room = Room::where('name', $item[0])->first();
            $checkIn = today()->addDays($item[1])->toDateString();
            $checkOut = today()->addDays($item[1] + $item[2])->toDateString();
            $price = $calculator->stay($room, $checkIn, $checkOut);

            $booking = $reservation->bookings()->create([
                'room_id' => $room->id,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'guests' => $item[3],
                'total_price' => $price['subtotal'],
            ]);
            $booking->status = 'confirmed';
            $booking->save();
        }

        $this->updateTotals($reservation);

        return $reservation;
    }

    // Adds an activity to a stay. dayOffset is days from today
    private function addActivity(Reservation $reservation, string $name, int $dayOffset, string $time, int $people): void
    {
        $activity = Activity::where('name', $name)->first();

        $activityBooking = new ActivityBooking();
        $activityBooking->reservation_id = $reservation->id;
        $activityBooking->activity_id = $activity->id;
        $activityBooking->date = today()->addDays($dayOffset);
        $activityBooking->start_time = $time;
        $activityBooking->people = $people;
        $activityBooking->total_price = $activity->price_per_person * $people;
        $activityBooking->save();

        $this->updateTotals($reservation);
    }

    // Adds an extra like early check-in to the bill
    private function addCharge(Reservation $reservation, string $description, float $amount): void
    {
        $charge = new Charge();
        $charge->reservation_id = $reservation->id;
        $charge->description = $description;
        $charge->amount = $amount;
        $charge->save();

        $this->updateTotals($reservation);
    }

    // Records a payment for either the deposit or everything owed so far
    private function pay(Reservation $reservation, string $type, string $method): void
    {
        $reservation->refresh();

        $payment = new Payment();
        $payment->reservation_id = $reservation->id;
        $payment->amount = $type == 'deposit' ? $reservation->deposit : $reservation->total;
        $payment->type = $type;
        $payment->method = $method;
        $payment->status = 'paid';
        $payment->note = 'Sample payment';
        $payment->save();
    }

    // Cancels every room early and gives the money back
    private function cancel(Reservation $reservation): void
    {
        foreach ($reservation->bookings as $booking) {
            $booking->status = 'cancelled';
            $booking->cancelled_at = now();
            $booking->save();
        }

        $refund = new Payment();
        $refund->reservation_id = $reservation->id;
        $refund->amount = $reservation->amountPaid();
        $refund->type = 'refund';
        $refund->method = 'desk';
        $refund->status = 'paid';
        $refund->note = 'Cancelled more than 3 days ahead, full refund';
        $refund->save();

        // With no rooms left, this marks the reservation cancelled
        $this->updateTotals($reservation);
    }

    // Leaves a review from a fake guest
    private function review(string $guestName, string $activityName, int $rating, string $body): void
    {
        $review = new Review();
        $review->user_id = User::where('name', $guestName)->first()->id;
        $review->activity_id = Activity::where('name', $activityName)->first()->id;
        $review->rating = $rating;
        $review->body = $body;
        $review->save();
    }

    // Same math the site uses: rooms + tax + activities + fees + extras
    private function updateTotals(Reservation $reservation): void
    {
        (new BookingCanceller())->updateTotals($reservation);
    }
}
