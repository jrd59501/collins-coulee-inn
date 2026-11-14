<?php

namespace App\Http\Controllers;

use App\Models\Activity;

class ActivityController extends Controller
{
    // Shows the list of all activities. Anyone can see this page
    public function index()
    {
        // Only activities that are turned on, with each one's review count
        // and average star rating, sorted by name
        $activities = Activity::where('is_active', true)
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderBy('name')
            ->get();

        return view('activities.index', [
            'activities' => $activities,
        ]);
    }

    // Shows one activity with its full description and reviews.
    // Laravel finds the activity from the id in the URL, like /activities/3
    public function show(Activity $activity)
    {
        if (! $activity->is_active) {
            abort(404);
        }

        $reviews = $activity->reviews()->with('user')->latest()->get();
        $averageRating = $activity->reviews()->avg('rating');

        // If someone is logged in, find their review of this activity (if they wrote one)
        $myReview = null;
        if (auth()->check()) {
            $myReview = $activity->reviews()->where('user_id', auth()->id())->first();
        }

        return view('activities.show', [
            'activity' => $activity,
            'reviews' => $reviews,
            'averageRating' => $averageRating,
            'myReview' => $myReview,
        ]);
    }
}