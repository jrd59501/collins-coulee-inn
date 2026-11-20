<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\Setting;
use App\Services\BookingCanceller;
use App\Services\PriceCalculator;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    // Shows all of this guest's reservations, newest first
    public function index()
    {
        $reservations = Reservation::where('user_id', auth()->id())
            ->with('bookings.room')
            ->latest()
            ->get();

        // Hide holds that ran out without being paid
        $reservations = $reservations->filter(function ($reservation) {
            return ! ($reservation->status == 'pending' && $reservation->expires_at->isPast());
        });

        return view('reservations.index', [
            'reservations' => $reservations,
        ]);
    }

    // Books every room in the cart as one reservation
    public function store(PriceCalculator $calculator)
    {
        $cart = session('cart', []);

        if (count($cart) == 0) {
            return redirect()->route('cart.index');
        }

        // Everything inside here saves together. If something goes wrong, none of it saves
        $reservation = DB::transaction(function () use ($cart, $calculator) {

            // Lock these rooms until we're done, so two people can't book the same room at once
            $roomIds = [];
            foreach ($cart as $item) {
                $roomIds[] = $item['room_id'];
            }
            Room::whereIn('id', $roomIds)->lockForUpdate()->get();

            // Make sure every room is still open. Someone else could have booked one
            foreach ($cart as $item) {
                $room = Room::find($item['room_id']);

                if (! $room->isAvailable($item['check_in'], $item['check_out'])) {
                    return null;
                }
            }

            $user = auth()->user();

            // Money and status are set here, not from a form
            $reservation = new Reservation();
            $reservation->user_id = $user->id;
            $reservation->guest_name = $user->name;
            $reservation->guest_email = $user->email;
            $reservation->status = 'pending';
            $reservation->expires_at = now()->addMinutes((int) Setting::get('hold_minutes', 30));
            $reservation->save();

            $subtotal = 0;
            $tax = 0;
            $deposit = 0;

            // One booking row for each room
            foreach ($cart as $item) {
                $room = Room::find($item['room_id']);
                $price = $calculator->stay($room, $item['check_in'], $item['check_out']);

                $reservation->bookings()->create([
                    'room_id' => $room->id,
                    'check_in' => $item['check_in'],
                    'check_out' => $item['check_out'],
                    'guests' => $item['guests'],
                    'total_price' => $price['subtotal'],
                ]);

                $subtotal = $subtotal + $price['subtotal'];
                $tax = $tax + $price['tax'];
                $deposit = $deposit + $price['deposit'];
            }

            $reservation->subtotal = $subtotal;
            $reservation->tax = $tax;
            $reservation->total = $subtotal + $tax;
            $reservation->deposit = $deposit;
            $reservation->save();

            return $reservation;
        });

        // null means one of the rooms got taken
        if (! $reservation) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'One of your rooms was just booked by someone else. Remove it and try again.']);
        }

        session()->forget('cart');

        return redirect()->route('reservations.show', $reservation);
    }

    // Shows one reservation. Only the guest who made it can see it
    public function show(Reservation $reservation, BookingCanceller $canceller)
    {
        if ($reservation->user_id != auth()->id()) {
            abort(403);
        }

        // Get the rooms too, so the page doesn't ask the database once per room
        $reservation->load('bookings.room', 'activityBookings.activity');

        $paid = $reservation->amountPaid();

        // For each activity that can still be cancelled, the last free day and what they'd get back
        $activityCancelInfo = [];
        $windowDays = (int) Setting::get('cancel_window_days', 3);
        foreach ($reservation->activityBookings as $activityBooking) {
            if ($activityBooking->status == 'booked' && ! $activityBooking->date->lt(today())) {
                $freeUntil = $activityBooking->date->copy()->subDays($windowDays);
                $activityCancelInfo[$activityBooking->id] = [
                    'free_until' => $freeUntil,
                    'is_late' => today()->gt($freeUntil),
                ];
            }
        }

        // For each room that can still be cancelled, work out the fee and refund
        $cancelInfo = [];
        if (in_array($reservation->status, ['pending', 'confirmed'])) {
            foreach ($reservation->bookings as $booking) {
                if ($booking->status != 'cancelled' && ! $booking->check_in->lt(today())) {
                    $cancelInfo[$booking->id] = $canceller->preview($booking);
                }
            }
        }

        return view('reservations.show', [
            'reservation' => $reservation,
            'paid' => $paid,
            'balance' => $reservation->total - $paid,
            // Every fee the inn kept, from cancelling or removing nights
            'fees' => $reservation->feesKept(),
            'activities' => $reservation->activitiesTotal(),
            'charges' => $reservation->charges()->get(),
            'activityCancelInfo' => $activityCancelInfo,
            'depositOwed' => $reservation->status == 'confirmed' ? $reservation->depositOwed() : 0,
            'cancelInfo' => $cancelInfo,
        ]);
    }
}