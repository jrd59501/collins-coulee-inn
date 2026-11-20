<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Services\PriceCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Shows the rooms in the list with prices and totals
    public function index(PriceCalculator $calculator)
    {
        $cart = session('cart', []);

        $items = [];
        $subtotal = 0;
        $tax = 0;
        $deposit = 0;
        $dates = [];

        foreach ($cart as $index => $item) {
            $room = Room::find($item['room_id']);

            $price = $calculator->stay($room, $item['check_in'], $item['check_out']);

            $items[] = [
                'index' => $index,
                'room' => $room,
                'check_in' => $item['check_in'],
                'check_out' => $item['check_out'],
                'guests' => $item['guests'],
                'price' => $price,
            ];

            $subtotal = $subtotal + $price['subtotal'];
            $tax = $tax + $price['tax'];
            $deposit = $deposit + $price['deposit'];

            // Save each room's dates so we can see if they're all the same
            $dates[] = $item['check_in'].' to '.$item['check_out'];
        }

        // If there's more than one set of dates, show a warning
        $differentDates = count(array_unique($dates)) > 1;

        return view('cart.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $subtotal + $tax,
            'deposit' => $deposit,
            'differentDates' => $differentDates,
        ]);
    }

    // Adds a room to the list
    public function store(Request $request, Room $room)
    {
        $data = $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.now()->addYear()->toDateString()],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests' => ['required', 'integer', 'min:1', 'max:'.$room->max_guests],
        ]);

        $nights = (int) Carbon::parse($data['check_in'])->diffInDays(Carbon::parse($data['check_out']));
        if ($nights > 30) {
            return back()->withErrors(['check_out' => 'The longest stay is 30 nights.']);
        }

        if (! $room->is_active || ! $room->isAvailable($data['check_in'], $data['check_out'])) {
            return back()->withErrors(['check_in' => 'This room isn\'t open for these dates.']);
        }

        // Stop the same room from being added twice for overlapping dates
        foreach (session('cart', []) as $item) {
            if ($item['room_id'] == $room->id
                && $item['check_in'] < $data['check_out']
                && $item['check_out'] > $data['check_in']) {
                return back()->withErrors(['check_in' => 'This room is already in your list for those dates.']);
            }
        }

        $request->session()->push('cart', [
            'room_id' => $room->id,
            'check_in' => $data['check_in'],
            'check_out' => $data['check_out'],
            'guests' => $data['guests'],
        ]);

        return redirect()->route('cart.index');
    }

    // Takes a room out of the list
    public function destroy(Request $request, int $index)
    {
        $cart = session('cart', []);

        unset($cart[$index]);

        // array_values fixes the numbering after one is removed (0, 1, 2 instead of 0, 2)
        $request->session()->put('cart', array_values($cart));

        return redirect()->route('cart.index');
    }
}