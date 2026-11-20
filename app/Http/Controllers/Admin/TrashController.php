<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Faq;
use App\Models\Review;

class TrashController extends Controller
{
    // Which kinds of things can be in the trash
    private array $types = [
        'activities' => Activity::class,
        'reviews' => Review::class,
        'faqs' => Faq::class,
    ];

    // MANAGER: everything deleted in the last 30 days
    public function index()
    {
        return view('admin.trash', [
            'activities' => Activity::onlyTrashed()->latest('deleted_at')->get(),
            // The review's activity might be in the trash too, so include those
            'reviews' => Review::onlyTrashed()->with(['user', 'activity' => function ($query) {
                $query->withTrashed();
            }])->latest('deleted_at')->get(),
            'faqs' => Faq::onlyTrashed()->latest('deleted_at')->get(),
        ]);
    }

    // MANAGER: bring something back out of the trash
    public function restore(string $type, int $id)
    {
        if (! isset($this->types[$type])) {
            abort(404);
        }

        $model = $this->types[$type];
        $item = $model::onlyTrashed()->findOrFail($id);
        $item->restore();

        return back()->with('status', 'Restored.');
    }
}
