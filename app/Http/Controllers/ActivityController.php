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
        // If the activity is turned off, act like the page doesn't exist
        if (! $activity->is_active) {
            abort(404);
        }

        // Get the reviews with who wrote them, newest first
        $reviews = $activity->reviews()->with('user')->latest()->get();

        // Average rating, or null if there are no reviews yet
        $averageRating = $activity->reviews()->avg('rating');

        return view('activities.show', [
            'activity' => $activity,
            'reviews' => $reviews,
            'averageRating' => $averageRating,
        ]);
    }
}