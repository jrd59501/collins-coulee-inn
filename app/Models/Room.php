<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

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
        // Lets us write Room::availableBetween($checkIn, $checkOut) to get only open rooms.
    // A method that starts with "scope" adds to a query like this
    public function scopeAvailableBetween(Builder $query, string $checkIn, string $checkOut): void
    {
        $query
            // No real booking that overlaps these dates
            ->whereDoesntHave('bookings', function ($bookings) use ($checkIn, $checkOut) {
                $bookings->where('check_in', '<', $checkOut)
                    ->where('check_out', '>', $checkIn)
                    ->where('status', '!=', 'canceled')
                    ->whereHas('reservation', function ($reservation) {
                        $reservation->where(function ($status) {
                            $status->whereIn('status', ['confirmed', 'checked_in'])
                                ->orWhere(function ($hold) {
                                    // Unpaid holds only count until they expire
                                    $hold->where('status', 'pending')->where('expires_at', '>', now());
                                });
                        });
                    });
            })
            // No maintenance block that overlaps and isn't fixed yet
            ->whereDoesntHave('blocks', function ($blocks) use ($checkIn, $checkOut) {
                $blocks->whereNull('fixed_at')
                    ->where('start_date', '<', $checkOut)
                    ->where('end_date', '>=', $checkIn);
            });
    }

    // true or false: is this one room open for these dates?
    public function isAvailable(string $checkIn, string $checkOut): bool
    {
        return Room::where('id', $this->id)->availableBetween($checkIn, $checkOut)->exists();
    }
}