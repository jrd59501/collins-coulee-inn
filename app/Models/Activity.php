<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Activity extends Model
{
    // Deleting puts it in the trash. Prunable clears out old trash
    use Prunable, SoftDeletes;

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

    // Trash older than 30 days gets removed for good by the daily cleanup
    public function prunable(): Builder
    {
        return static::onlyTrashed()->where('deleted_at', '<=', now()->subDays(30));
    }

    // Photo for this activity. Anything new gets the wheat field
    public function photo(): string
    {
        $photos = [
            '4 Wheeler Tour' => 'atvs',
            'Pheasant Hunt' => 'hunters-pond',
            'River Fishing Trip' => 'coulee-spring',
            'Farm and Barn Tour' => 'round-barn-day',
            'Rocky Mountain Front Day Trip' => 'gravel-road',
            'Self-Guided Hunting Access' => 'mule-deer',
            'Small Town Bar Crawl' => 'grain-bins',
            'Snowmobile Tour' => 'winter-river',
            'Trap and Target Shooting' => 'weather-vane',
            'Sunset Tractor Ride' => 'old-tractor',
        ];

        return $photos[$this->name] ?? 'wheat-field-sky';
    }
}
