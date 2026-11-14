<?php

namespace App\Http\Controllers;

use App\Models\Activity;

class ActivityController extends Controller
{
    // Shows the list of all activities. Anyone can see this page
    public function index()
    {
        // Get only activities that are turned on (is_active = true),
        // count each one's reviews, get its average star rating,
        // and sort them by name
        $activities = Activity::where('is_active', true)
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderBy('name')
            ->get();

        // Send the activities to the view at resources/views/activities/index.blade.php
        return view('activities.index', [
            'activities' => $activities,
        ]);
    }
}