<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Services\PriceCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // Shows all rooms. If the guest searched dates, only open rooms show, with prices
    public function index(Request $request, PriceCalculator $calculator)
    {
        $query = Room::where('is_active', true)->orderBy('price_per_night');

        $search = null;
        $prices = [];

        if ($request->filled('check_in')) {
            $search = $request->validate([
                'check_in' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.now()->addYear()->toDateString()],
                'check_out' => ['required', 'date', 'after:check_in'],
                'guests' => ['required', 'integer', 'min:1', 'max:6'],
            ]);

            $checkIn = $search['check_in'];
            $checkOut = $search['check_out'];

            // Longest stay is one month
            $search['nights'] = (int) Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut));
            if ($search['nights'] > 30) {
                return back()->withErrors(['check_out' => 'The longest stay is 30 nights.'])->withInput();
            }

            $query->where('max_guests', '>=', $search['guests'])

                // No real booking that overlaps these dates
                ->whereDoesntHave('bookings', function ($bookings) use ($checkIn, $checkOut) {
                    $bookings->where('check_in', '<', $checkOut)
                        ->where('check_out', '>', $checkIn)
                        ->where('status', '!=', 'canceled')
                        ->whereHas('reservation', function ($reservation) {
                            $reservation->where(function ($status) {
                                $status->whereIn('status', ['confirmed', 'checked_in'])
                                    ->orWhere(function ($hold) {
                                        // Unpaid holds only count until they expire
                                        $hold->where('status', 'pending')->where('expires_at', '>', now());
                                    });
                            });
                        });
                })

                // No maintenance block that overlaps and isn't fixed yet
                ->whereDoesntHave('blocks', function ($blocks) use ($checkIn, $checkOut) {
                    $blocks->whereNull('fixed_at')
                        ->where('start_date', '<', $checkOut)
                        ->where('end_date', '>=', $checkIn);
                });
        }

        $rooms = $query->get();

        // Work out the price of each open room for the dates they picked
        if ($search) {
            foreach ($rooms as $room) {
                $prices[$room->id] = $calculator->stay($room, $search['check_in'], $search['check_out']);
            }
        }

        return view('rooms.index', [
            'rooms' => $rooms,
            'search' => $search,
            'prices' => $prices,
        ]);
    }
}