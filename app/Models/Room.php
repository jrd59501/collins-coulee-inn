<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    // Columns that can be filled in all at once, like Room::create([...])
    protected $fillable = [
        'name',
        'type',
        'beds',
        'max_guests',
        'price_per_night',
        'description',
        'is_active',
    ];

    // Makes price show 2 decimals and is_active come back as true/false
    protected function casts(): array
    {
        return [
            'price_per_night' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // A room has many bookings. Lets us write $room->bookings
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
        // The maintenance log for this room
    public function blocks(): HasMany
    {
        return $this->hasMany(RoomBlock::class);
    }
}