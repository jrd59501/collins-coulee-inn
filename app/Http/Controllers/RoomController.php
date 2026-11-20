<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Services\PriceCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RoomController extends Controller
{
    // Shows all rooms. If the guest searched dates, only open rooms show, with prices
    public function index(Request $request, PriceCalculator $calculator)
    {
        $query = Room::where('is_active', true)->orderBy('price_per_night');

        $search = null;
        $prices = [];

        if ($request->filled('check_in')) {
            $search = $this->validateSearch($request);

            $query->where('max_guests', '>=', $search['guests'])
                ->availableBetween($search['check_in'], $search['check_out']);
        }

        $rooms = $query->get();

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

    // Shows one room. If dates were picked, shows whether it's open and the full price
    public function show(Request $request, Room $room, PriceCalculator $calculator)
    {
        if (! $room->is_active) {
            abort(404);
        }

        $search = null;
        $available = false;
        $price = null;

        if ($request->filled('check_in')) {
            $search = $this->validateSearch($request);

            $available = $search['guests'] <= $room->max_guests
                && $room->isAvailable($search['check_in'], $search['check_out']);

            if ($available) {
                $price = $calculator->stay($room, $search['check_in'], $search['check_out']);
            }
        }

        return view('rooms.show', [
            'room' => $room,
            'search' => $search,
            'available' => $available,
            'price' => $price,
        ]);
    }

    // Both pages check dates the same way, so the rules live in one place
    private function validateSearch(Request $request): array
    {
        $search = $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.now()->addYear()->toDateString()],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests' => ['required', 'integer', 'min:1', 'max:6'],
        ]);

        // Longest stay is one month
        $search['nights'] = (int) Carbon::parse($search['check_in'])->diffInDays(Carbon::parse($search['check_out']));

        if ($search['nights'] > 30) {
            throw ValidationException::withMessages(['check_out' => 'The longest stay is 30 nights.']);
        }

        return $search;
    }
}