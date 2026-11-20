<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservation extends Model
{
    // Only guest info can be filled from a form.
    // Money, status, and user_id are set by our code on purpose
    protected $fillable = [
        'guest_name',
        'guest_phone',
        'guest_email',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'deposit' => 'decimal:2',
        'expires_at' => 'datetime',
        'keeps_deposit' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function activityBookings(): HasMany
    {
        return $this->hasMany(ActivityBooking::class);
    }

    // What the guest has paid, minus anything we gave back
    public function amountPaid(): float
    {
        $paid = $this->payments()->where('status', 'paid')->where('type', '!=', 'refund')->sum('amount');
        $refunded = $this->payments()->where('status', 'paid')->where('type', 'refund')->sum('amount');

        return $paid - $refunded;
    }

    // Extras the front desk added, like early check-in
    public function charges(): HasMany
    {
        return $this->hasMany(Charge::class);
    }

    public function chargesTotal(): float
    {
        return (float) $this->charges()->sum('amount');
    }

    // Every fee the inn kept, from rooms and activities
    public function feesKept(): float
    {
        return (float) $this->bookings()->sum('cancel_fee') + (float) $this->activityBookings()->sum('cancel_fee');
    }

    // Price of the activities still booked on this stay
    public function activitiesTotal(): float
    {
        return (float) $this->activityBookings()->where('status', 'booked')->sum('total_price');
    }

    // Deposit they still owe. Fees the inn kept don't count toward the deposit
    public function depositOwed(): float
    {
        $owed = $this->deposit - ($this->amountPaid() - $this->feesKept());

        return max(0, round($owed, 2));
    }

    // The stay day by day: check in, activities, check out. Sorted by time
    public function itinerary(): array
    {
        $days = [];

        foreach ($this->bookings as $booking) {
            if ($booking->status == 'cancelled') {
                continue;
            }
            $days[$booking->check_in->toDateString()][] = ['time' => '15:00', 'text' => 'Check in, '.$booking->room->name];
            $days[$booking->check_out->toDateString()][] = ['time' => '11:00', 'text' => 'Check out, '.$booking->room->name];
        }

        foreach ($this->activityBookings as $activityBooking) {
            if ($activityBooking->status != 'booked') {
                continue;
            }
            $people = $activityBooking->people.' '.($activityBooking->people == 1 ? 'person' : 'people');
            $days[$activityBooking->date->toDateString()][] = ['time' => $activityBooking->start_time, 'text' => $activityBooking->activity->name.', '.$people];
        }

        // Days in order, then each day's plans in time order
        ksort($days);
        foreach ($days as $date => $items) {
            usort($items, function ($a, $b) {
                return strcmp($a['time'], $b['time']);
            });
            $days[$date] = $items;
        }

        return $days;
    }
}