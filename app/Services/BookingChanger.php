<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingChanger
{
    // Works out what changing the dates would cost, without changing anything.
    // The change page uses this so the guest sees the cost before they confirm
    public function preview(Booking $booking, string $newCheckIn, string $newCheckOut): array
    {
        $windowDays = (int) Setting::get('cancel_window_days', 3);
        $feePercent = (float) Setting::get('late_cancel_percent', 50);
        $depositPercent = (float) Setting::get('deposit_percent', 20);

        $newIn = Carbon::parse($newCheckIn);
        $newOut = Carbon::parse($newCheckOut);

        $oldNights = (int) $booking->check_in->diffInDays($booking->check_out);
        $newNights = (int) $newIn->diffInDays($newOut, false);

        $result = [
            'error' => null,
            'check_in' => $newIn,
            'check_out' => $newOut,
            'old_nights' => $oldNights,
            'new_nights' => $newNights,
            'old_price' => (float) $booking->total_price,
            'new_price' => 0,
            'fee' => 0,
            'extra_deposit' => 0,
        ];

        // Changes follow the same 3 day rule as free cancelling
        if (today()->gt($booking->check_in->copy()->subDays($windowDays))) {
            $result['error'] = 'Dates can only be changed more than '.$windowDays.' days before check-in. Call the front desk.';
            return $result;
        }

        if ($newIn->lt(today()) || $newIn->gt(today()->addYear())) {
            $result['error'] = 'Pick a check-in between today and one year from now.';
            return $result;
        }

        if ($newNights < 1 || $newNights > 30) {
            $result['error'] = 'A stay can be 1 to 30 nights.';
            return $result;
        }

        if ($newIn->eq($booking->check_in) && $newOut->eq($booking->check_out)) {
            $result['error'] = 'Those are the same dates you already have.';
            return $result;
        }

        // Skip this booking when checking, or it would block itself
        if (! $booking->room->isAvailable($newCheckIn, $newCheckOut, $booking->id)) {
            $result['error'] = $booking->room->name.' isn\'t open for those dates.';
            return $result;
        }

        // Booked activities have to stay inside the stay
        $otherRooms = $booking->reservation->bookings()
            ->where('status', '!=', 'cancelled')
            ->where('id', '!=', $booking->id)
            ->get();
        $stayStart = $newIn->toDateString();
        $stayEnd = $newOut->toDateString();
        foreach ($otherRooms as $otherRoom) {
            $stayStart = min($stayStart, $otherRoom->check_in->toDateString());
            $stayEnd = max($stayEnd, $otherRoom->check_out->toDateString());
        }
        $activityOutside = $booking->reservation->activityBookings()
            ->where('status', 'booked')
            ->where(function ($query) use ($stayStart, $stayEnd) {
                $query->where('date', '<', $stayStart)->orWhere('date', '>', $stayEnd);
            })
            ->exists();
        if ($activityOutside) {
            $result['error'] = 'You have an activity booked outside those dates. Cancel it first.';
            return $result;
        }

        $calculator = new PriceCalculator();
        $result['new_price'] = $calculator->stay($booking->room, $newCheckIn, $newCheckOut)['subtotal'];

        // Taking nights off costs half of each night removed, using their old average night
        if ($newNights < $oldNights) {
            $averageNight = $result['old_price'] / $oldNights;
            $result['fee'] = round($averageNight * ($oldNights - $newNights) * $feePercent / 100, 2);

            // Same as cancelling: never keep more than they paid toward this room
            $canceller = new BookingCanceller();
            $result['fee'] = min($result['fee'], $canceller->paidShare($booking));
        }

        // Adding one night needs no more deposit. Adding more than one needs 20% of the extra cost
        if ($newNights - $oldNights > 1 && $result['new_price'] > $result['old_price']) {
            $result['extra_deposit'] = round(($result['new_price'] - $result['old_price']) * $depositPercent / 100, 2);
        }

        return $result;
    }

    // Changes the dates, keeps any fee, and refunds them if they paid more than the new total
    public function change(Booking $booking, string $newCheckIn, string $newCheckOut): array
    {
        return DB::transaction(function () use ($booking, $newCheckIn, $newCheckOut) {
            // Lock the room so nobody books these dates while we're changing
            Room::where('id', $booking->room_id)->lockForUpdate()->first();

            // Check again inside the lock, things could have changed since they looked
            $preview = $this->preview($booking, $newCheckIn, $newCheckOut);
            if ($preview['error']) {
                return $preview;
            }

            $reservation = $booking->reservation;

            $booking->check_in = $newCheckIn;
            $booking->check_out = $newCheckOut;
            $booking->total_price = $preview['new_price'];
            // cancel_fee holds every fee the inn kept on this room
            $booking->cancel_fee = $booking->cancel_fee + $preview['fee'];
            $booking->save();

            // Re-add the money using the new dates
            $taxRate = (float) Setting::get('tax_rate', 8);
            $subtotal = $reservation->bookings()->where('status', '!=', 'cancelled')->sum('total_price');
            $feesKept = $reservation->feesKept();
            $activities = $reservation->activitiesTotal();
            $tax = round($subtotal * $taxRate / 100, 2);

            $reservation->subtotal = $subtotal;
            $reservation->tax = $tax;
            $reservation->total = $subtotal + $tax + $activities + $feesKept + $reservation->chargesTotal();
            // The deposit goes up when they add more than one night.
            // If they took nights off, it can come down, but never above 20% of the rooms
            $depositPercent = (float) Setting::get('deposit_percent', 20);
            if ($preview['extra_deposit'] > 0) {
                $reservation->deposit = $reservation->deposit + $preview['extra_deposit'];
            } else {
                $reservation->deposit = min($reservation->deposit, round(($subtotal + $activities) * $depositPercent / 100, 2));
            }
            $reservation->save();

            // If they already paid more than the new total, send the extra back
            $paid = $reservation->amountPaid();
            if ($paid > $reservation->total) {
                $canceller = new BookingCanceller();
                $canceller->refund($reservation, round($paid - $reservation->total, 2), $booking->room->name.' dates changed');
            }

            return $preview;
        });
    }
}
