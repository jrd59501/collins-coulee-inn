<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Activity extends Model
{
        use SoftDeletes;
    // Columns that can be filled in all at once, like Activity::create([...])
   protected $fillable = [
        'name',
        'description',
        'price_per_person',
        'season',
        'is_active',
        'book_online',
        'contact_phone',
        'capacity',
        'duration_minutes',
        'start_times',
    ];

    // Makes price show 2 decimals and is_active come back as true/false
    protected $casts = [
        'price_per_person' => 'decimal:2',
        'is_active' => 'boolean',
        'book_online' => 'boolean',
        // Turns the JSON into a normal PHP array for us
        'start_times' => 'array',
    ];

    // An activity has many reviews. Lets us write $activity->reviews
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
        public function activityBookings(): HasMany
    {
        return $this->hasMany(ActivityBooking::class);
    }
}