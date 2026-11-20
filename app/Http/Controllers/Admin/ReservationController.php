<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Charge;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\Setting;
use App\Models\User;
use App\Services\PriceCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    // New booking page for phone calls and walk-ins
    public function create(Request $request, PriceCalculator $calculator)
    {
        $search = null;
        $rooms = collect();
        $prices = [];
        $foundGuest = null;

        // Look up a guest's account by email so their info fills in
        if ($request->filled('find_email')) {
            $foundGuest = User::where('email', $request->find_email)->first();
        }

        // Once dates are picked, only show rooms that are open and fit everyone
        if ($request->filled('check_in')) {
            $search = $this->validateDates($request);

            $rooms = Room::where('is_active', true)
                ->where('max_guests', '>=', $search['guests'])
                ->availableBetween($search['check_in'], $search['check_out'])
                ->orderBy('name')
                ->get();

            foreach ($rooms as $room) {
                $prices[$room->id] = $calculator->stay($room, $search['check_in'], $search['check_out']);
            }
        }

        return view('admin.reservations.create', [
            'search' => $search,
            'rooms' => $rooms,
            'prices' => $prices,
            'foundGuest' => $foundGuest,
        ]);
    }

    // Saves a desk booking. No hold, the desk takes payment on the reservation page
    public function store(Request $request, PriceCalculator $calculator)
    {
        $search = $this->validateDates($request);

        $data = $request->validate([
            'room_ids' => ['required', 'array', 'min:1'],
            'room_ids.*' => ['integer', 'exists:rooms,id'],
            'guest_name' => ['required', 'string', 'max:255'],
            'guest_phone' => ['required', 'string', 'max:30'],
            'guest_email' => ['nullable', 'email', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'room_ids.required' => 'Pick at least one room.',
        ]);

        $reservation = DB::transaction(function () use ($search, $data, $calculator) {
            // Lock the rooms so a guest online can't grab them at the same moment
            Room::whereIn('id', $data['room_ids'])->lockForUpdate()->get();

            foreach ($data['room_ids'] as $roomId) {
                $room = Room::find($roomId);

                if (! $room->is_active
                    || $room->max_guests < $search['guests']
                    || ! $room->isAvailable($search['check_in'], $search['check_out'])) {
                    return null;
                }
            }

            $reservation = new Reservation();
            $reservation->fill([
                'guest_name' => $data['guest_name'],
                'guest_phone' => $data['guest_phone'],
                'guest_email' => $data['guest_email'],
                'notes' => $data['notes'],
            ]);

            // If the email matches an account, link it so it shows up in their My bookings
            if ($data['guest_email']) {
                $user = User::where('email', $data['guest_email'])->first();
                if ($user) {
                    $reservation->user_id = $user->id;
                }
            }

            // Desk bookings are confirmed right away. No 30 minute hold
            $reservation->status = 'confirmed';
            $reservation->save();

            $subtotal = 0;
            $tax = 0;
            $deposit = 0;

            foreach ($data['room_ids'] as $roomId) {
                $room = Room::find($roomId);
                $price = $calculator->stay($room, $search['check_in'], $search['check_out']);

                $reservation->bookings()->create([
                    'room_id' => $room->id,
                    'check_in' => $search['check_in'],
                    'check_out' => $search['check_out'],
                    'guests' => $search['guests'],
                    'total_price' => $price['subtotal'],
                ]);

                $subtotal = $subtotal + $price['subtotal'];
                $tax = $tax + $price['tax'];
                $deposit = $deposit + $price['deposit'];
            }

            $reservation->bookings()->update(['status' => 'confirmed']);

            $reservation->subtotal = $subtotal;
            $reservation->tax = $tax;
            $reservation->total = $subtotal + $tax;
            $reservation->deposit = $deposit;
            $reservation->save();

            return $reservation;
        });

        if (! $reservation) {
            return back()->withInput()
                ->withErrors(['room_ids' => 'One of those rooms was just booked. Search again.']);
        }

        return redirect()->route('admin.reservations.show', $reservation)->with('status', 'Booked.');
    }

    // The desk's view of a reservation: guest info, money, and check in or out
    public function show(Reservation $reservation)
    {
        $reservation->load('bookings.room', 'payments', 'activityBookings.activity', 'charges');

        $paid = $reservation->amountPaid();
        $balance = round($reservation->total - $paid, 2);

        // First day of the stay, so we know if they can check in yet
        $firstDay = $reservation->bookings->where('status', '!=', 'cancelled')->min('check_in');

        return view('admin.reservations.show', [
            'reservation' => $reservation,
            'paid' => $paid,
            'balance' => $balance,
            'canCheckIn' => $reservation->status == 'confirmed' && $firstDay && ! $firstDay->isFuture() && $balance <= 0,
            'arrivesToday' => $reservation->status == 'confirmed' && $firstDay && ! $firstDay->isFuture(),
            // If this no-show got rebooked, link to the new one
            'rebookedTo' => Reservation::where('rebooked_from_id', $reservation->id)->first(),
        ]);
    }

    // Front desk takes cash or card at the counter
    public function recordPayment(Request $request, Reservation $reservation)
    {
        if (! in_array($reservation->status, ['confirmed', 'checked_in'])) {
            return back()->withErrors(['amount' => 'This reservation can\'t take payments.']);
        }

        $balance = round($reservation->total - $reservation->amountPaid(), 2);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:'.$balance],
            'method' => ['required', 'in:cash,card'],
        ]);

        $payment = new Payment();
        $payment->reservation_id = $reservation->id;
        $payment->amount = $data['amount'];
        $payment->type = 'balance';
        $payment->method = $data['method'];
        $payment->status = 'paid';
        $payment->note = 'Taken by '.auth()->user()->name;
        $payment->save();

        return back()->with('status', '$'.number_format($data['amount'], 2).' paid by '.$data['method'].'.');
    }

    // Guest is here. Only once everything is paid
    public function checkIn(Reservation $reservation)
    {
        $balance = round($reservation->total - $reservation->amountPaid(), 2);
        $firstDay = $reservation->bookings()->where('status', '!=', 'cancelled')->min('check_in');

        if ($reservation->status != 'confirmed' || $balance > 0 || Carbon::parse($firstDay)->isFuture()) {
            return back()->withErrors(['check_in' => 'Take the balance first, and they can only check in on or after their first day.']);
        }

        $reservation->status = 'checked_in';
        $reservation->save();

        return redirect()->route('admin.front-desk')->with('status', $reservation->guest_name.' checked in.');
    }

    // Guest is leaving
    public function checkOut(Reservation $reservation)
    {
        if ($reservation->status != 'checked_in') {
            return back()->withErrors(['check_out' => 'Only checked-in guests can check out.']);
        }

        $reservation->status = 'checked_out';
        $reservation->save();

        return redirect()->route('admin.front-desk')->with('status', $reservation->guest_name.' checked out.');
    }

    // Adds early check-in or late check-out to the bill with one click
    public function addCharge(Request $request, Reservation $reservation)
    {
        if (! in_array($reservation->status, ['confirmed', 'checked_in'])) {
            return back()->withErrors(['charge' => 'Extras can only be added to current stays.']);
        }

        $data = $request->validate([
            'type' => ['required', 'in:early_checkin,late_checkout'],
        ]);

        // The price comes from Settings so the manager can change it
        if ($data['type'] == 'early_checkin') {
            $description = 'Early check-in';
            $amount = (float) Setting::get('early_checkin_fee', 25);
        } else {
            $description = 'Late check-out';
            $amount = (float) Setting::get('late_checkout_fee', 25);
        }

        $this->addToBill($reservation, $description, $amount);

        return back()->with('status', $description.' added. $'.number_format($amount, 2).' is on the bill.');
    }

    // Guest never showed up. Keep what they paid and free the rooms
    public function noShow(Reservation $reservation)
    {
        $firstDay = $reservation->bookings()->where('status', '!=', 'cancelled')->min('check_in');

        if ($reservation->status != 'confirmed' || Carbon::parse($firstDay)->isFuture()) {
            return back()->withErrors(['no_show' => 'Only today\'s arrivals can be marked no-show.']);
        }

        // The inn keeps the deposit, and they don't owe anything more
        $reservation->status = 'no_show';
        $reservation->total = $reservation->amountPaid();
        $reservation->save();

        return back()->with('status', 'Marked no-show. The deposit is kept and the rooms are open again. Reach out to the guest.');
    }

    // Rebooks a no-show: same rooms, new dates, deposit moves over, plus the rebooking fee
    public function rebook(Request $request, Reservation $reservation, PriceCalculator $calculator)
    {
        if ($reservation->status != 'no_show') {
            abort(404);
        }

        $request->merge(['guests' => $reservation->bookings->max('guests')]);
        $search = $this->validateDates($request);
        $oldRooms = $reservation->bookings()->where('status', '!=', 'cancelled')->get();

        $newReservation = DB::transaction(function () use ($reservation, $search, $oldRooms, $calculator) {
            Room::whereIn('id', $oldRooms->pluck('room_id'))->lockForUpdate()->get();

            foreach ($oldRooms as $oldRoom) {
                if (! $oldRoom->room->isAvailable($search['check_in'], $search['check_out'])) {
                    return null;
                }
            }

            $new = new Reservation();
            $new->fill([
                'guest_name' => $reservation->guest_name,
                'guest_phone' => $reservation->guest_phone,
                'guest_email' => $reservation->guest_email,
                'notes' => $reservation->notes,
            ]);
            $new->user_id = $reservation->user_id;
            $new->status = 'confirmed';
            // If they cancel the rebooked stay, the inn keeps the deposit
            $new->keeps_deposit = true;
            $new->rebooked_from_id = $reservation->id;
            $new->save();

            $subtotal = 0;
            $tax = 0;
            $deposit = 0;
            foreach ($oldRooms as $oldRoom) {
                $price = $calculator->stay($oldRoom->room, $search['check_in'], $search['check_out']);
                $new->bookings()->create([
                    'room_id' => $oldRoom->room_id,
                    'check_in' => $search['check_in'],
                    'check_out' => $search['check_out'],
                    'guests' => $oldRoom->guests,
                    'total_price' => $price['subtotal'],
                ]);
                $subtotal = $subtotal + $price['subtotal'];
                $tax = $tax + $price['tax'];
                $deposit = $deposit + $price['deposit'];
            }
            $new->bookings()->update(['status' => 'confirmed']);

            $new->subtotal = $subtotal;
            $new->tax = $tax;
            $new->total = $subtotal + $tax;
            $new->deposit = $deposit;
            $new->save();

            // Move their payments to the new stay, so the deposit counts there
            Payment::where('reservation_id', $reservation->id)->update(['reservation_id' => $new->id]);

            $this->addToBill($new, 'Rebooking fee', (float) Setting::get('rebooking_fee', 25));

            // The old one is done. Nothing left on it
            $reservation->status = 'rebooked';
            $reservation->total = 0;
            $reservation->save();

            return $new;
        });

        if (! $newReservation) {
            return back()->withInput()->withErrors(['check_in' => 'Those rooms aren\'t open for those dates.']);
        }

        return redirect()->route('admin.reservations.show', $newReservation)
            ->with('status', 'Rebooked. The deposit moved over and the rebooking fee was added.');
    }

    // Saves a charge and adds it to the total
    private function addToBill(Reservation $reservation, string $description, float $amount): void
    {
        $charge = new Charge();
        $charge->reservation_id = $reservation->id;
        $charge->description = $description;
        $charge->amount = $amount;
        $charge->created_by = auth()->id();
        $charge->save();

        $reservation->total = $reservation->total + $amount;
        $reservation->save();
    }

    // Same date rules as the guest site
    private function validateDates(Request $request): array
    {
        $search = $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.now()->addYear()->toDateString()],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests' => ['required', 'integer', 'min:1', 'max:6'],
        ]);

        $search['nights'] = (int) Carbon::parse($search['check_in'])->diffInDays(Carbon::parse($search['check_out']));

        if ($search['nights'] > 30) {
            throw ValidationException::withMessages(['check_out' => 'The longest stay is 30 nights.']);
        }

        return $search;
    }
}
