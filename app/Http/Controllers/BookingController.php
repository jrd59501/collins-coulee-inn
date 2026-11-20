<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingCanceller;

class BookingController extends Controller
{
    // Cancels one room in a reservation
    public function cancel(Booking $booking, BookingCanceller $canceller)
    {
        $reservation = $booking->reservation;

        if ($reservation->user_id != auth()->id()) {
            abort(403);
        }

        // Can't cancel a room that's already cancelled, already started, or checked in
        $canCancel = $booking->status != 'cancelled'
            && ! $booking->check_in->lt(today())
            && in_array($reservation->status, ['pending', 'confirmed']);

        if (! $canCancel) {
            return redirect()->route('reservations.show', $reservation)
                ->withErrors(['cancel' => 'This room can\'t be cancelled online. Call the front desk.']);
        }

        $result = $canceller->cancel($booking);

        $message = $booking->room->name.' cancelled.';
        if ($result['refund'] > 0) {
            $message = $message.' $'.number_format($result['refund'], 2).' is going back to your card.';
        }

        return redirect()->route('reservations.show', $reservation)->with('status', $message);
    }
}