<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Saves a review. If this user already reviewed this activity,
    // their old review gets replaced instead of making a second one
    public function store(Request $request, Activity $activity)
    {
        // Don't allow reviews on activities that are turned off
        if (! $activity->is_active) {
            abort(404);
        }

        // VERIFIED REVIEWS: only guests who actually did this activity
        if (! $request->user()->hasDoneActivity($activity)) {
            abort(403);
        }

        // VALIDATION: rating must be a whole number 1 to 5,
        // and the text is required and can't be longer than 1000 characters.
        // If anything fails, Laravel sends the user back with error messages
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        // Look for this user's existing review of this activity.
        // withTrashed() also finds reviews in the trash,
        // so we reuse that row instead of breaking the one-per-user rule
        $review = Review::withTrashed()
            ->where('user_id', $request->user()->id)
            ->where('activity_id', $activity->id)
            ->first();

        // If it was in the trash, bring it back
        if ($review && $review->trashed()) {
            $review->restore();
        }

        // No review yet, so start a new one.
        // user_id comes from who's logged in, NOT from the form
        if (! $review) {
            $review = new Review();
            $review->user_id = $request->user()->id;
            $review->activity_id = $activity->id;
        }

        // Fill in (or replace) the rating and text, then save
        $review->rating = $validated['rating'];
        $review->body = $validated['body'];
        $review->save();

        return redirect()
            ->route('activities.show', $activity)
            ->with('status', 'Your review was saved.');
    }

    // Deletes a review, but only if it belongs to the logged-in user
    public function destroy(Request $request, Review $review)
    {
        // ACCESS CONTROL: if this isn't your review, stop with "403 Forbidden".
        // This protects the URL even if someone types it in directly
        if ($review->user_id !== $request->user()->id) {
            abort(403);
        }

        // Remember which activity it was for, so we can go back to that page
        $activity = $review->activity;

        // The guest deleted their own review, so remove it for real.
        // The trash is only for when a manager deletes something
        $review->forceDelete();

        return redirect()
            ->route('activities.show', $activity)
            ->with('status', 'Your review was deleted.');
    }
}