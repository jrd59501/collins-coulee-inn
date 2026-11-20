<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityBooking;
use App\Models\Reservation;
use App\Models\Setting;
use App\Services\BookingCanceller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityBookingController extends Controller
{
    // Adds an activity to one of the guest's paid stays
    public function store(Request $request, Activity $activity)
    {
        if (! $activity->is_active || ! $activity->book_online) {
            abort(404);
        }

        $data = $request->validate([
            'reservation_id' => ['required', 'integer'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'in:'.implode(',', $activity->start_times ?? [])],
            'people' => ['required', 'integer', 'min:1', 'max:'.$activity->capacity],
        ]);

        $reservation = Reservation::findOrFail($data['reservation_id']);

        // Only their own paid stay
        if ($reservation->user_id != auth()->id()) {
            abort(403);
        }
        if (! in_array($reservation->status, ['confirmed', 'checked_in'])) {
            return back()->withErrors(['reservation_id' => 'Pay the deposit on that stay first.'])->withInput();
        }

        // The activity has to be during the stay (check-out day counts, for morning trips)
        $rooms = $reservation->bookings()->where('status', '!=', 'cancelled')->get();
        $firstDay = $rooms->min('check_in')->toDateString();
        $lastDay = $rooms->max('check_out')->toDateString();
        if ($data['date'] < $firstDay || $data['date'] > $lastDay) {
            return back()->withErrors(['date' => 'Pick a day during your stay.'])->withInput();
        }

        $result = DB::transaction(function () use ($activity, $reservation, $data) {
            // Lock the activity so two guests can't take the last spots at the same time
            Activity::where('id', $activity->id)->lockForUpdate()->first();

            // Spots already taken at that day and time
            $taken = ActivityBooking::where('activity_id', $activity->id)
                ->where('date', $data['date'])
                ->where('start_time', $data['start_time'])
                ->where('status', 'booked')
                ->whereHas('reservation', function ($query) {
                    $query->whereIn('status', ['confirmed', 'checked_in']);
                })
                ->sum('people');

            $spotsLeft = $activity->capacity - $taken;
            if ($data['people'] > $spotsLeft) {
                return 'Only '.max(0, $spotsLeft).' spots left at that time.';
            }

            $activityBooking = new ActivityBooking();
            $activityBooking->fill([
                'activity_id' => $activity->id,
                'date' => $data['date'],
                'start_time' => $data['start_time'],
                'people' => $data['people'],
            ]);
            $activityBooking->reservation_id = $reservation->id;
            $activityBooking->total_price = $data['people'] * $activity->price_per_person;
            $activityBooking->status = 'booked';
            $activityBooking->save();

            // Same 20% deposit as rooms. No lodging tax on activities
            $depositPercent = (float) Setting::get('deposit_percent', 20);
            $reservation->deposit = $reservation->deposit + round($activityBooking->total_price * $depositPercent / 100, 2);
            $reservation->total = $reservation->total + $activityBooking->total_price;
            $reservation->save();

            return null;
        });

        // A message back means it didn't book
        if ($result) {
            return back()->withErrors(['people' => $result])->withInput();
        }

        return redirect()->route('reservations.show', $reservation)
            ->with('status', $activity->name.' booked. Pay the deposit below to hold your spots.');
    }

    // Cancels an activity. Same 3 day rule as rooms
    public function cancel(ActivityBooking $activityBooking, BookingCanceller $canceller)
    {
        $reservation = $activityBooking->reservation;

        if ($reservation->user_id != auth()->id()) {
            abort(403);
        }

        if ($activityBooking->status != 'booked' || $activityBooking->date->lt(today())) {
            return back()->withErrors(['cancel' => 'This activity can\'t be cancelled online.']);
        }

        $windowDays = (int) Setting::get('cancel_window_days', 3);
        $depositPercent = (float) Setting::get('deposit_percent', 20);
        $isLate = today()->gt($activityBooking->date->copy()->subDays($windowDays));

        // What they've paid toward this activity. Late cancels keep it, free cancels refund it
        $share = $canceller->paidShareFor($reservation, (float) $activityBooking->total_price);
        $fee = $isLate ? $share : 0;
        $refund = round($share - $fee, 2);

        DB::transaction(function () use ($activityBooking, $reservation, $canceller, $fee, $refund, $depositPercent) {
            $activityBooking->status = 'cancelled';
            $activityBooking->cancel_fee = $fee;
            $activityBooking->save();

            if ($refund > 0) {
                $canceller->refund($reservation, $refund, $activityBooking->activity->name.' cancelled');
            }

            // Take this activity's deposit back off, then re-add the totals
            $activityDeposit = round($activityBooking->total_price * $depositPercent / 100, 2);
            $reservation->deposit = max(0, $reservation->deposit - $activityDeposit);
            $canceller->updateTotals($reservation, false);
        });

        $message = $activityBooking->activity->name.' cancelled.';
        if ($refund > 0) {
            $message = $message.' $'.number_format($refund, 2).' is going back to your card.';
        }

        return redirect()->route('reservations.show', $reservation)->with('status', $message);
    }
}
