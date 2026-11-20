<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Review extends Model
{
    // Deleting puts it in the trash (fills in deleted_at) instead of removing it
    use Prunable, SoftDeletes;

    // Only the rating and text come from the form.
    // user_id and activity_id get set by our code using who's logged in,
    // so nobody can post a review as someone else
    protected $fillable = [
        'rating',
        'body',
    ];

    // A review belongs to one user. Lets us write $review->user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // A review belongs to one activity. Lets us write $review->activity
    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    // Trash older than 30 days gets removed for good by the daily cleanup
    public function prunable(): Builder
    {
        return static::onlyTrashed()->where('deleted_at', '<=', now()->subDays(30));
    }
}
