<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingCanceller;
use App\Services\BookingChanger;
use Illuminate\Http\Request;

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

        // Cancelling the last room would leave activities with no stay
        $roomsLeft = $reservation->bookings()->where('status', '!=', 'cancelled')->count();
        if ($roomsLeft == 1 && $reservation->activityBookings()->where('status', 'booked')->exists()) {
            return redirect()->route('reservations.show', $reservation)
                ->withErrors(['cancel' => 'Cancel your activities first, then the room.']);
        }

        $result = $canceller->cancel($booking);

        $message = $booking->room->name.' cancelled.';
        if ($result['refund'] > 0) {
            $message = $message.' $'.number_format($result['refund'], 2).' is going back to your card.';
        }

        return redirect()->route('reservations.show', $reservation)->with('status', $message);
    }

    // Shows the change dates page. If they picked new dates, shows what it would cost
    public function edit(Request $request, Booking $booking, BookingChanger $changer)
    {
        if (! $this->canChange($booking)) {
            return redirect()->route('reservations.show', $booking->reservation)
                ->withErrors(['dates' => 'This room\'s dates can\'t be changed online. Call the front desk.']);
        }

        $preview = null;

        if ($request->filled('check_in')) {
            $request->validate([
                'check_in' => ['required', 'date'],
                'check_out' => ['required', 'date'],
            ]);

            $preview = $changer->preview($booking, $request->check_in, $request->check_out);
        }

        return view('bookings.edit', [
            'booking' => $booking,
            'preview' => $preview,
        ]);
    }

    // Saves the new dates
    public function update(Request $request, Booking $booking, BookingChanger $changer)
    {
        if (! $this->canChange($booking)) {
            abort(403);
        }

        $request->validate([
            'check_in' => ['required', 'date'],
            'check_out' => ['required', 'date'],
        ]);

        $result = $changer->change($booking, $request->check_in, $request->check_out);

        // Something changed since they looked, like the room got booked
        if ($result['error']) {
            return redirect()->route('bookings.edit', [
                'booking' => $booking,
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
            ])->withErrors(['dates' => $result['error']]);
        }

        $message = $booking->room->name.' moved to '.$result['check_in']->format('M j').' to '.$result['check_out']->format('M j').'.';
        if ($result['extra_deposit'] > 0) {
            $message = $message.' Pay the extra deposit below to keep the new nights.';
        }

        return redirect()->route('reservations.show', $booking->reservation)->with('status', $message);
    }

    // Only the guest's own paid rooms that aren't cancelled can be changed
    private function canChange(Booking $booking): bool
    {
        $reservation = $booking->reservation;

        if ($reservation->user_id != auth()->id()) {
            abort(403);
        }

        return $reservation->status == 'confirmed' && $booking->status != 'cancelled';
    }
}
