<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    // Columns that can be filled in all at once, like Activity::create([...])
    protected $fillable = [
        'name',
        'description',
        'price_per_person',
        'season',
        'is_active',
    ];

    // Makes price show 2 decimals and is_active come back as true/false
    protected function casts(): array
    {
        return [
            'price_per_person' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // An activity has many reviews. Lets us write $activity->reviews
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}