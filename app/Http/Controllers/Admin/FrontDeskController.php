<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;

class FrontDeskController extends Controller
{
    // The front desk's main page: who's coming, who's here, who's leaving, what's open
    public function index()
    {
        $today = today()->toDateString();
        $tomorrow = today()->addDay()->toDateString();

        // Paid reservations with a room starting today
        $arrivals = Reservation::where('status', 'confirmed')
            ->whereHas('bookings', function ($bookings) use ($today) {
                $bookings->whereDate('check_in', $today)->where('status', '!=', 'cancelled');
            })
            ->with('bookings.room')
            ->get();

        // Everyone checked in right now
        $staying = Reservation::where('status', 'checked_in')
            ->with('bookings.room')
            ->get();

        // Checked-in guests whose last room ends today (or earlier, if they stayed past it)
        $departures = $staying->filter(function ($reservation) use ($today) {
            $lastDay = $reservation->bookings->where('status', '!=', 'cancelled')->max('check_out');
            return $lastDay && $lastDay->toDateString() <= $today;
        });

        // Rooms nobody has tonight
        $openTonight = Room::where('is_active', true)
            ->availableBetween($today, $tomorrow)
            ->orderBy('name')
            ->get();

        return view('admin.front-desk', [
            'arrivals' => $arrivals,
            'staying' => $staying,
            'departures' => $departures,
            'openTonight' => $openTonight,
        ]);
    }
}
