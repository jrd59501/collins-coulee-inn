<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityBooking extends Model
{
    // total_price and status are set by our code
    protected $fillable = [
        'activity_id',
        'date',
        'start_time',
        'people',
    ];

    protected $casts = [
        'date' => 'date',
        'total_price' => 'decimal:2',
        'cancel_fee' => 'decimal:2',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function activity(): BelongsTo
    {
        // Still show the name even if a manager deleted the activity later
        return $this->belongsTo(Activity::class)->withTrashed();
    }
}