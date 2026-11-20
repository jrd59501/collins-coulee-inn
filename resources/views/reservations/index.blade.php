<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'My bookings'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
    @include('partials.nav')
    <main class="max-w-3xl px-6 py-12 mx-auto">
        <h1 class="text-3xl font-semibold">My bookings</h1>

        @if ($reservations->isEmpty())
            <p class="mt-8 text-zinc-500">No bookings yet. <a href="{{ route('rooms.index') }}" class="underline">Find a room</a></p>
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
                   class="flex items-start justify-between p-6 transition border rounded-lg border-zinc-200 hover:border-zinc-400 dark:border-zinc-700 dark:hover:border-zinc-500">
                    <div>
                        <h2 class="font-semibold">
                            {{ $firstDay->format('D, M j') }} to {{ $lastDay->format('D, M j, Y') }}
                        </h2>
                        <p class="mt-1 text-sm">{{ $rooms }}</p>
                        <p class="text-sm text-zinc-500">Reservation #{{ $reservation->id }}</p>
                    </div>

                    <div class="text-right">
                        <p class="font-medium">${{ number_format($reservation->total, 2) }}</p>
                        <p class="mt-1 text-sm {{ $label == 'Not paid yet' ? 'text-amber-600' : 'text-zinc-500' }}">{{ $label }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </main>
</body>
</html>