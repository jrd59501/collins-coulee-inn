<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faq extends Model
{
    // Deleting puts it in the trash. Prunable clears out old trash
    use Prunable, SoftDeletes;

    protected $fillable = [
        'question',
        'answer',
        'sort_order',
    ];

    // Trash older than 30 days gets removed for good by the daily cleanup
    public function prunable(): Builder
    {
        return static::onlyTrashed()->where('deleted_at', '<=', now()->subDays(30));
    }
}
