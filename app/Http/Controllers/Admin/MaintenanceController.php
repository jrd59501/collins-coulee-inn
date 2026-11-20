<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomBlock;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    // Every room, and whether it's blocked for repairs right now
    public function index()
    {
        $rooms = Room::orderBy('name')
            ->withCount('blocks')
            ->with(['blocks' => function ($blocks) {
                // Only the repairs that aren't fixed yet
                $blocks->whereNull('fixed_at')->orderBy('start_date');
            }])
            ->get();

        return view('admin.rooms.index', [
            'rooms' => $rooms,
        ]);
    }

    // One room's maintenance log, newest first
    public function show(Room $room)
    {
        $blocks = $room->blocks()->with('createdBy', 'fixedBy')->latest('start_date')->get();

        return view('admin.rooms.show', [
            'room' => $room,
            'blocks' => $blocks,
        ]);
    }

    // Takes a room out of booking for repairs.
    // If guests are already booked then, show who first and make staff confirm
    public function store(Request $request, Room $room)
    {
        $data = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        // end_date is the last broken day, so a stay overlaps if it starts on or before it
        $affected = Booking::where('room_id', $room->id)
            ->where('status', '!=', 'cancelled')
            ->where('check_in', '<=', $data['end_date'])
            ->where('check_out', '>', $data['start_date'])
            ->whereHas('reservation', function ($query) {
                $query->whereIn('status', ['pending', 'confirmed', 'checked_in']);
            })
            ->with('reservation')
            ->get();

        if ($affected->isNotEmpty() && ! $request->boolean('confirm')) {
            $list = [];
            foreach ($affected as $booking) {
                $list[] = [
                    'id' => $booking->reservation_id,
                    'text' => $booking->reservation->guest_name.', '.$booking->check_in->format('M j').' to '.$booking->check_out->format('M j'),
                ];
            }

            return back()->withInput()->with('affected', $list);
        }

        $block = new RoomBlock();
        $block->fill($data);
        $block->room_id = $room->id;
        $block->created_by = auth()->id();
        $block->save();

        return redirect()->route('admin.rooms.show', $room)->with('status', $room->name.' is blocked.');
    }

    // Repair is done. The room can be booked again
    public function fix(Request $request, RoomBlock $block)
    {
        $data = $request->validate([
            'fixed_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $block->fixed_note = $data['fixed_note'];
        $block->fixed_at = now();
        $block->fixed_by = auth()->id();
        $block->save();

        return back()->with('status', 'Marked fixed. '.$block->room->name.' is open again.');
    }
}
