@extends('layouts.site', ['title' => 'My bookings'])

@section('content')
    <main id="content" class="max-w-3xl px-6 py-12 mx-auto">
        <h1 class="text-4xl font-semibold font-display">My bookings</h1>

        @if ($reservations->isEmpty())
            <p class="mt-8 text-sage">No bookings yet. <a href="{{ route('rooms.index') }}" class="underline">Find a room</a></p>
        @endif

        <div class="mt-8 space-y-4">
            @foreach ($reservations as $reservation)
                @php
                    // First day in and last day out across all the rooms
                    $firstDay = $reservation->bookings->min('check_in');
                    $lastDay = $reservation->bookings->max('check_out');

                    // Room names in one line, like "Room 101, Room 102"
                    $rooms = $reservation->bookings->map(function ($booking) {
                        return $booking->room->name;
                    })->join(', ');

                    // Plain words for the status
                    if ($reservation->status == 'pending') {
                        $label = 'Not paid yet';
                    } elseif ($reservation->status == 'confirmed' && $lastDay->isPast()) {
                        $label = 'Past stay';
                    } elseif ($reservation->status == 'confirmed') {
                        $label = 'Confirmed';
                    } else {
                        $label = ucfirst(str_replace('_', ' ', $reservation->status));
                    }
                @endphp

                <a href="{{ route('reservations.show', $reservation) }}"
                   class="flex items-start justify-between gap-4 p-6 transition border rounded border-line hover:border-sage">
                    {{-- Photo of the first room. alt is empty because the room names are written out --}}
                    <img src="/images/{{ $reservation->bookings->first()->room->photo() }}-small.webp" alt=""
                         class="hidden object-cover w-24 rounded sm:block aspect-[4/3] shrink-0">
                    <div class="flex-1">
                        <h2 class="text-lg font-semibold font-display">
                            {{ $firstDay->format('D, M j') }} to {{ $lastDay->format('D, M j, Y') }}
                        </h2>
                        <p class="mt-1 text-sm">{{ $rooms }}</p>
                        <p class="text-sm text-sage">Reservation #{{ $reservation->id }}</p>
                    </div>

                    <div class="text-right">
                        <p class="font-medium">${{ number_format($reservation->total, 2) }}</p>
                        <p class="mt-1 text-sm {{ $label == 'Not paid yet' ? 'text-barn' : 'text-sage' }}">{{ $label }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </main>
@endsection
