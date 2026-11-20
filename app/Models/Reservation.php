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

    // Deposit they still owe. Fees the inn kept don't count toward the deposit
    public function depositOwed(): float
    {
        $feesKept = $this->bookings()->sum('cancel_fee');
        $owed = $this->deposit - ($this->amountPaid() - $feesKept);

        return max(0, round($owed, 2));
    }
}