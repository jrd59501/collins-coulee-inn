<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    // Columns that can be filled in all at once.
    // status is left out so only our payment code can mark something paid
    protected $fillable = [
        'booking_id',
        'amount',
        'stripe_session_id',
    ];

    // Makes amount always show 2 decimals
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    // A payment belongs to one booking. Lets us write $payment->booking
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}