<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Stripe\StripeClient;

class PaymentController extends Controller
{
    // Sends the guest to Stripe's payment page
    public function checkout(Request $request, Reservation $reservation)
    {
        if ($reservation->user_id != auth()->id()) {
            abort(403);
        }

        $data = $request->validate([
            'type' => ['required', 'in:deposit,full'],
        ]);

        // Two times they can pay online: the rooms are still held, or they added nights and owe more deposit
        $isHeld = $reservation->status == 'pending' && $reservation->expires_at->isFuture();
        $owesDeposit = $reservation->status == 'confirmed' && $reservation->depositOwed() > 0;

        if (! $isHeld && ! $owesDeposit) {
            return redirect()->route('reservations.show', $reservation)
                ->withErrors(['payment' => 'This reservation can\'t be paid right now.']);
        }

        if ($owesDeposit) {
            $amount = $reservation->depositOwed();
            $name = 'Reservation #'.$reservation->id.' extra deposit';
        } elseif ($data['type'] == 'deposit') {
            $amount = $reservation->deposit;
            $name = 'Reservation #'.$reservation->id.' deposit';
        } else {
            $amount = $reservation->total;
            $name = 'Reservation #'.$reservation->id;
        }

        // Stripe gives guests up to 31 minutes to pay, so hold the rooms that long too
        if ($isHeld) {
            $reservation->expires_at = now()->addMinutes(31);
            $reservation->save();
        }

        $stripe = new StripeClient(config('services.stripe.secret'));

        $session = $stripe->checkout->sessions->create([
            'mode' => 'payment',
            'customer_email' => auth()->user()->email,
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => 'Collins Coulee Inn, '.$name],
                    // Stripe wants cents, so $144.80 becomes 14480
                    'unit_amount' => (int) round($amount * 100),
                ],
                'quantity' => 1,
            ]],
            // Extra info Stripe hands back to us after they pay
            'metadata' => [
                'reservation_id' => $reservation->id,
                'type' => $data['type'],
            ],
            'expires_at' => now()->addMinutes(31)->timestamp,
            'success_url' => route('payments.success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('reservations.show', $reservation),
        ]);

        return redirect($session->url);
    }

    // Stripe sends the guest back here after they pay
    public function success(Request $request)
    {
        $request->validate([
            'session_id' => ['required', 'string'],
        ]);

        // Ask Stripe directly. Never trust the URL alone, someone could fake it
        $stripe = new StripeClient(config('services.stripe.secret'));
        $session = $stripe->checkout->sessions->retrieve($request->query('session_id'));

        $reservation = Reservation::findOrFail($session->metadata->reservation_id);

        if ($reservation->user_id != auth()->id()) {
            abort(403);
        }

        if ($session->payment_status != 'paid') {
            return redirect()->route('reservations.show', $reservation)
                ->withErrors(['payment' => 'The payment didn\'t go through.']);
        }

        // If they refresh this page, don't save the same payment twice
        $alreadySaved = Payment::where('stripe_session_id', $session->id)->exists();

        if (! $alreadySaved) {
            DB::transaction(function () use ($session, $reservation) {
                $payment = new Payment();
                $payment->reservation_id = $reservation->id;
                $payment->amount = $session->amount_total / 100;
                $payment->type = $session->metadata->type;
                $payment->method = 'stripe';
                $payment->stripe_session_id = $session->id;
                $payment->status = 'paid';
                $payment->save();

                // Paid means the rooms are theirs now, no more hold
                $reservation->status = 'confirmed';
                $reservation->expires_at = null;
                $reservation->save();

                $reservation->bookings()->update(['status' => 'confirmed']);
            });
        }

        return redirect()->route('reservations.show', $reservation)
            ->with('status', 'Payment received. You\'re booked.');
    }
}