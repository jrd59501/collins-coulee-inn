<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Stripe\StripeClient;

class BookingCanceller
{
    // Works out what cancelling this room would cost, without changing anything.
    // The reservation page uses this to show the fee before they click
    public function preview(Booking $booking): array
    {
        $reservation = $booking->reservation;
        $windowDays = (int) Setting::get('cancel_window_days', 3);
        $latePercent = (float) Setting::get('late_cancel_percent', 50);

        // Last day to cancel for free. For a Nov 27 check-in that's Nov 24
        $freeUntil = $booking->check_in->copy()->subDays($windowDays);
        $isLate = today()->gt($freeUntil);

        // Money they've paid that's still sitting on rooms they haven't cancelled.
        // Fees already kept from cancelled rooms don't count
        $feesKept = $reservation->bookings()->where('status', 'cancelled')->sum('cancel_fee');
        $moneyOnRooms = $reservation->amountPaid() - $feesKept;

        // Split that money between the rooms by price. A $362 room out of $724 gets half
        $roomsTotal = $reservation->bookings()->where('status', '!=', 'cancelled')->sum('total_price');
        $share = 0;
        if ($roomsTotal > 0) {
            $share = round($moneyOnRooms * $booking->total_price / $roomsTotal, 2);
        }

        $fee = 0;
        if ($isLate) {
            $calculator = new PriceCalculator();
            $oneNight = $calculator->nightPrice($booking->room, $booking->check_in);
            $fee = round($oneNight * $latePercent / 100, 2);

            // Small inn, so never keep more than they paid toward this room
            $fee = min($fee, $share);
        }

        return [
            'free_until' => $freeUntil,
            'is_late' => $isLate,
            'fee' => $fee,
            'refund' => round($share - $fee, 2),
        ];
    }

    // Cancels the room, refunds their card, and updates the reservation totals
    public function cancel(Booking $booking): array
    {
        $preview = $this->preview($booking);
        $reservation = $booking->reservation;

        // If Stripe fails, none of the database changes save
        DB::transaction(function () use ($booking, $reservation, $preview) {
            $booking->status = 'cancelled';
            $booking->cancel_fee = $preview['fee'];
            $booking->cancelled_at = now();
            $booking->save();

            if ($preview['refund'] > 0) {
                $this->refund($reservation, $preview['refund'], $booking->room->name.' cancelled');
            }

            $this->updateTotals($reservation);
        });

        return $preview;
    }

    // Sends money back to their card and saves a refund row
    private function refund(Reservation $reservation, float $amount, string $note): void
    {
        $payment = new Payment();
        $payment->reservation_id = $reservation->id;
        $payment->amount = $amount;
        $payment->type = 'refund';
        $payment->status = 'paid'; // "paid" here means the refund went through
        $payment->note = $note;

        // Find the card payment to refund
        $cardPayment = $reservation->payments()
            ->where('method', 'stripe')
            ->where('type', '!=', 'refund')
            ->latest()
            ->first();

        if ($cardPayment) {
            $stripe = new StripeClient(config('services.stripe.secret'));
            $session = $stripe->checkout->sessions->retrieve($cardPayment->stripe_session_id);

            $stripe->refunds->create([
                'payment_intent' => $session->payment_intent,
                'amount' => (int) round($amount * 100),
            ]);

            $payment->method = 'stripe';
        } else {
            // They paid at the desk, so the desk hands the money back
            $payment->method = 'desk';
        }

        $payment->save();
    }

    // Re-adds the money using only the rooms that are still booked
    private function updateTotals(Reservation $reservation): void
    {
        $activeRooms = $reservation->bookings()->where('status', '!=', 'cancelled')->get();
        $feesKept = $reservation->bookings()->where('status', 'cancelled')->sum('cancel_fee');

        $taxRate = (float) Setting::get('tax_rate', 8);
        $depositPercent = (float) Setting::get('deposit_percent', 20);

        $subtotal = $activeRooms->sum('total_price');
        $tax = round($subtotal * $taxRate / 100, 2);

        $reservation->subtotal = $subtotal;
        $reservation->tax = $tax;
        $reservation->deposit = round($subtotal * $depositPercent / 100, 2);
        // Fees kept stay on the bill so the balance still adds up
        $reservation->total = $subtotal + $tax + $feesKept;

        // No rooms left means the whole reservation is cancelled
        if ($activeRooms->count() == 0) {
            $reservation->status = 'cancelled';
            $reservation->expires_at = null;
        }

        $reservation->save();
    }
}