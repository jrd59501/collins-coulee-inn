<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityBooking;
use App\Models\Booking;
use App\Models\Charge;
use App\Models\Payment;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // MANAGER: money, occupancy, and what's popular for one month
    public function index(Request $request)
    {
        // Month from the URL like ?month=2026-11, or this month
        $month = Carbon::parse($request->query('month', today()->format('Y-m')).'-01');
        $start = $month->copy()->startOfMonth();
        $end = $month->copy()->endOfMonth();

        // MONEY: everything paid this month, split by how it was paid
        $payments = Payment::where('status', 'paid')->whereBetween('created_at', [$start, $end->copy()->endOfDay()])->get();

        $moneyIn = $payments->where('type', '!=', 'refund');
        $refunds = $payments->where('type', 'refund')->sum('amount');

        $byMethod = [
            'Card online' => $moneyIn->where('method', 'stripe')->sum('amount'),
            'Card at desk' => $moneyIn->where('method', 'card')->sum('amount'),
            'Cash' => $moneyIn->where('method', 'cash')->sum('amount'),
        ];

        // Extras like early check-in and rebooking fees
        $extras = Charge::whereBetween('created_at', [$start, $end->copy()->endOfDay()])->sum('amount');

        // OCCUPANCY: nights sold out of every night we could have sold
        $realStatuses = ['confirmed', 'checked_in', 'checked_out'];
        $bookings = Booking::where('status', '!=', 'cancelled')
            ->where('check_in', '<=', $end->toDateString())
            ->where('check_out', '>', $start->toDateString())
            ->whereHas('reservation', function ($query) use ($realStatuses) {
                $query->whereIn('status', $realStatuses);
            })
            ->with('room')
            ->get();

        $nightsByRoom = [];
        $nightsSold = 0;
        foreach ($bookings as $booking) {
            // Only count the nights that fall inside this month
            $from = $booking->check_in->max($start);
            $to = $booking->check_out->min($end->copy()->addDay()->startOfDay());
            $nights = (int) $from->diffInDays($to);

            $nightsSold = $nightsSold + $nights;
            $name = $booking->room->name;
            $nightsByRoom[$name] = ($nightsByRoom[$name] ?? 0) + $nights;
        }

        $roomCount = Room::where('is_active', true)->count();
        $nightsPossible = $roomCount * $month->daysInMonth;
        $occupancy = $nightsPossible > 0 ? round($nightsSold / $nightsPossible * 100) : 0;

        // Most nights first, top 5
        arsort($nightsByRoom);
        $topRooms = array_slice($nightsByRoom, 0, 5, true);

        // ACTIVITIES: people booked this month, most first
        $topActivities = ActivityBooking::where('status', 'booked')
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->whereHas('reservation', function ($query) use ($realStatuses) {
                $query->whereIn('status', $realStatuses);
            })
            ->with('activity')
            ->get()
            ->groupBy('activity_id')
            ->map(function ($group) {
                return ['name' => $group->first()->activity->name, 'people' => $group->sum('people')];
            })
            ->sortByDesc('people')
            ->take(5);

        return view('admin.reports', [
            'month' => $month,
            'byMethod' => $byMethod,
            'totalIn' => $moneyIn->sum('amount'),
            'refunds' => $refunds,
            'extras' => $extras,
            'occupancy' => $occupancy,
            'nightsSold' => $nightsSold,
            'nightsPossible' => $nightsPossible,
            'topRooms' => $topRooms,
            'topActivities' => $topActivities,
        ]);
    }
}
