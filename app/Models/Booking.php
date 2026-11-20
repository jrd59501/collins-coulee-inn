<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    // status and cancel_fee are left out on purpose so forms can't set them
    protected $fillable = [
        'room_id',
        'check_in',
        'check_out',
        'guests',
        'total_price',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'total_price' => 'decimal:2',
        'cancel_fee' => 'decimal:2',
        'cancelled_at' => 'datetime',
    ];

    // The reservation this room belongs to
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}