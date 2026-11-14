<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    // Columns that can be filled in all at once.
    // status is left out on purpose so a form can't set a booking to "paid"
    protected $fillable = [
        'user_id',
        'room_id',
        'check_in',
        'check_out',
        'guests',
        'total_price',
    ];

    // Turns the dates into real date objects so we can do math with them
    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'total_price' => 'decimal:2',
        ];
    }

    // A booking belongs to one user. Lets us write $booking->user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // A booking belongs to one room. Lets us write $booking->room
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    // A booking can have payments. Lets us write $booking->payments
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}