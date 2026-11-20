<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }


    // A user has many reviews. Lets us write $user->reviews
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
        public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
        // Is this person a manager?
    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    // Did this person actually do this activity? Only they can review it
    public function hasDoneActivity(Activity $activity): bool
    {
        return ActivityBooking::where('activity_id', $activity->id)
            ->where('status', 'booked')
            ->where('date', '<=', today()->toDateString())
            ->whereHas('reservation', function ($reservation) {
                $reservation->where('user_id', $this->id)
                    ->whereIn('status', ['confirmed', 'checked_in', 'checked_out']);
            })
            ->exists();
    }

    // Is this person staff (front desk or manager)?
    public function isStaff(): bool
    {
        return $this->role === 'front_desk' || $this->role === 'manager';
    }
}