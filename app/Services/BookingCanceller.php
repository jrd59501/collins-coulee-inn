<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\ApiErrorException;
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

        $share = $this->paidShare($booking);

        $fee = 0;

        // A rebooked no-show keeps the deposit no matter when they cancel
        if ($reservation->keeps_deposit) {
            $isLate = true;
            $fee = $share;
        } elseif ($isLate) {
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

    // How much of what they paid counts toward this one room
    public function paidShare(Booking $booking): float
    {
        return $this->paidShareFor($booking->reservation, (float) $booking->total_price);
    }

    // How much of what they paid counts toward one thing on the reservation (a room or an activity)
    public function paidShareFor(Reservation $reservation, float $price): float
    {
        // Money they've paid that's still sitting on things they haven't cancelled.
        // Fees the inn already kept don't count
        $moneyOnStay = $reservation->amountPaid() - $reservation->feesKept();

        // Split that money by price. A $362 room out of $724 of stuff gets half
        $roomsTotal = $reservation->bookings()->where('status', '!=', 'cancelled')->sum('total_price');
        $everything = $roomsTotal + $reservation->activitiesTotal();
        if ($everything == 0) {
            return 0;
        }

        return round($moneyOnStay * $price / $everything, 2);
    }

    // Cancels the room, refunds their card, and updates the reservation totals
    public function cancel(Booking $booking): array
    {
        $preview = $this->preview($booking);
        $reservation = $booking->reservation;

        // If Stripe fails, none of the database changes save
        DB::transaction(function () use ($booking, $reservation, $preview) {
            $booking->status = 'cancelled';
            // Add to any fee already kept on this room, like from removing a night
            $booking->cancel_fee = $booking->cancel_fee + $preview['fee'];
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
    public function refund(Reservation $reservation, float $amount, string $note): void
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

            // If the refund fails, write it in the log, then stop so the room isn't cancelled without the money going back
            try {
                $stripe->refunds->create([
                    'payment_intent' => $session->payment_intent,
                    'amount' => (int) round($amount * 100),
                ]);
            } catch (ApiErrorException $e) {
                Log::error('Stripe refund failed', [
                    'reservation_id' => $reservation->id,
                    'amount' => $amount,
                    'message' => $e->getMessage(),
                ]);

                throw $e;
            }

            $payment->method = 'stripe';
        } else {
            // They paid at the desk, so the desk hands the money back
            $payment->method = 'desk';
        }

        $payment->save();
    }

    // Re-adds the money using only the rooms and activities that are still booked.
    // Pass false to leave the deposit alone
    public function updateTotals(Reservation $reservation, bool $resetDeposit = true): void
    {
        $activeRooms = $reservation->bookings()->where('status', '!=', 'cancelled')->get();
        $feesKept = $reservation->feesKept();
        $activities = $reservation->activitiesTotal();

        $taxRate = (float) Setting::get('tax_rate', 8);
        $depositPercent = (float) Setting::get('deposit_percent', 20);

        $subtotal = $activeRooms->sum('total_price');
        $tax = round($subtotal * $taxRate / 100, 2);

        $reservation->subtotal = $subtotal;
        $reservation->tax = $tax;
        if ($resetDeposit) {
            $reservation->deposit = round(($subtotal + $activities) * $depositPercent / 100, 2);
        }
        // Fees kept stay on the bill so the balance still adds up. Activities have no lodging tax
        $reservation->total = $subtotal + $tax + $activities + $feesKept + $reservation->chargesTotal();

        // No rooms left means the whole reservation is cancelled
        if ($activeRooms->count() == 0) {
            $reservation->status = 'cancelled';
            $reservation->expires_at = null;
        }

        $reservation->save();
    }
}