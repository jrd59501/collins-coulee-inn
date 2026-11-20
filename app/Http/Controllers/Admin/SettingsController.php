<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Season;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    // Every setting the manager can change, with the words shown on the page
    private array $labels = [
        'tax_rate' => 'Lodging tax (%)',
        'deposit_percent' => 'Deposit (%)',
        'weekend_extra' => 'Fri and Sat extra per night ($)',
        'cancel_window_days' => 'Free cancel up to (days before check-in)',
        'late_cancel_percent' => 'Late cancel fee (% of one night)',
        'early_checkin_fee' => 'Early check-in ($)',
        'late_checkout_fee' => 'Late check-out ($)',
        'rebooking_fee' => 'No-show rebooking fee ($)',
        'hold_minutes' => 'Unpaid hold (minutes)',
    ];

    // MANAGER: money rules and seasons
    public function index()
    {
        $values = [];
        foreach ($this->labels as $key => $label) {
            $values[$key] = Setting::get($key);
        }

        return view('admin.settings', [
            'labels' => $this->labels,
            'values' => $values,
            'seasons' => Season::orderBy('start_date')->get(),
        ]);
    }

    // MANAGER: save the money rules. Only changes new bookings, not ones already made
    public function update(Request $request)
    {
        $rules = [];
        foreach ($this->labels as $key => $label) {
            $rules[$key] = ['required', 'numeric', 'min:0', 'max:10000'];
        }

        $data = $request->validate($rules);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('status', 'Settings saved.');
    }

    // MANAGER: add a season, like next year's hunting season
    public function storeSeason(Request $request)
    {
        Season::create($this->validateSeason($request));

        return back()->with('status', 'Season added.');
    }

    // MANAGER: change a season's dates or price bump
    public function updateSeason(Request $request, Season $season)
    {
        $season->update($this->validateSeason($request));

        return back()->with('status', $season->name.' saved.');
    }

    // MANAGER: remove a season
    public function destroySeason(Season $season)
    {
        $season->delete();

        return back()->with('status', 'Season removed.');
    }

    private function validateSeason(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'percent_increase' => ['required', 'integer', 'min:0', 'max:100'],
        ]);
    }
}
