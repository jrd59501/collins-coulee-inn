<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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

    // Lets us write Room::availableBetween($checkIn, $checkOut) to get only open rooms
    // $ignoreBookingId lets a booking skip itself when we're changing its dates
    public function scopeAvailableBetween(Builder $query, string $checkIn, string $checkOut, ?int $ignoreBookingId = null): void
    {
        $query
            // No real booking that overlaps these dates
            ->whereDoesntHave('bookings', function ($bookings) use ($checkIn, $checkOut, $ignoreBookingId) {
                if ($ignoreBookingId) {
                    $bookings->where('bookings.id', '!=', $ignoreBookingId);
                }

                // whereDate compares only the day, so it works the same on MySQL and SQLite
                $bookings->whereDate('check_in', '<', $checkOut)
                    ->whereDate('check_out', '>', $checkIn)
                    ->where('status', '!=', 'cancelled')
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
                    ->whereDate('start_date', '<', $checkOut)
                    ->whereDate('end_date', '>=', $checkIn);
            });
    }

    // true or false: is this one room open for these dates?
    public function isAvailable(string $checkIn, string $checkOut, ?int $ignoreBookingId = null): bool
    {
        return Room::where('id', $this->id)->availableBetween($checkIn, $checkOut, $ignoreBookingId)->exists();
    }

    // Which of the 4 kinds of room this is. Used to pick the room photos
    public function kind(): string
    {
        if ($this->type == 'suite') {
            return $this->beds == 1 ? 'king-suite' : 'family-suite';
        }

        return $this->beds == 1 ? 'queen' : 'two-queen';
    }

    // The 3 inside photos for this kind of room, like queen-1, queen-2, queen-3
    public function photos(): array
    {
        return [
            $this->kind().'-1',
            $this->kind().'-2',
            $this->kind().'-3',
        ];
    }

    // Main photo for cards and lists
    public function photo(): string
    {
        return $this->photos()[0];
    }
}
