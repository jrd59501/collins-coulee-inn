<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ActivityController extends Controller
{
    // Every activity, including hidden ones. Front desk and managers
    public function index()
    {
        $activities = Activity::withCount('reviews')->orderBy('name')->get();

        return view('admin.activities.index', [
            'activities' => $activities,
        ]);
    }

    // Front desk and managers can hide or show an activity on the site
    public function toggle(Activity $activity)
    {
        $activity->is_active = ! $activity->is_active;
        $activity->save();

        $word = $activity->is_active ? 'showing' : 'hidden';

        return back()->with('status', $activity->name.' is now '.$word.'.');
    }

    // MANAGER: blank form for a new activity
    public function create()
    {
        return view('admin.activities.form', [
            'activity' => new Activity(),
        ]);
    }

    // MANAGER: save a new activity
    public function store(Request $request)
    {
        Activity::create($this->validateActivity($request));

        return redirect()->route('admin.activities.index')->with('status', 'Activity added.');
    }

    // MANAGER: edit an activity and see its reviews
    public function edit(Activity $activity)
    {
        $reviews = $activity->reviews()->with('user')->latest()->get();

        return view('admin.activities.form', [
            'activity' => $activity,
            'reviews' => $reviews,
        ]);
    }

    // MANAGER: save changes
    public function update(Request $request, Activity $activity)
    {
        $activity->update($this->validateActivity($request));

        return redirect()->route('admin.activities.index')->with('status', $activity->name.' saved.');
    }

    // MANAGER: move to the trash. It can be brought back for 30 days
    public function destroy(Activity $activity)
    {
        $activity->delete();

        return redirect()->route('admin.activities.index')
            ->with('status', $activity->name.' moved to the trash.');
    }

    // MANAGER: move a review to the trash
    public function destroyReview(Review $review)
    {
        $review->delete();

        return back()->with('status', 'Review moved to the trash.');
    }

    // Same rules for adding and editing
    private function validateActivity(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price_per_person' => ['required', 'numeric', 'min:0', 'max:10000'],
            'season' => ['required', 'string', 'max:50'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:100'],
            'duration_minutes' => ['nullable', 'integer', 'min:15', 'max:1440'],
            'start_times' => ['nullable', 'string', 'max:200'],
        ]);

        // A checkbox only sends a value when it's checked
        $data['book_online'] = $request->boolean('book_online');

        // "09:00, 13:00" becomes ["09:00", "13:00"]
        $times = [];
        if (! empty($data['start_times'])) {
            foreach (explode(',', $data['start_times']) as $time) {
                $time = trim($time);

                if ($time == '') {
                    continue;
                }

                if (! preg_match('/^\d{2}:\d{2}$/', $time)) {
                    throw ValidationException::withMessages(['start_times' => 'Write times like 09:00, 13:00']);
                }

                $times[] = $time;
            }
        }
        $data['start_times'] = $times;

        // Booking online needs set times and a group size
        if ($data['book_online'] && (count($times) == 0 || empty($data['capacity']))) {
            throw ValidationException::withMessages(['start_times' => 'Online activities need start times and a group size.']);
        }

        return $data;
    }
}
