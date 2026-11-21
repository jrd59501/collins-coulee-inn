<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Front desk'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark-ok">
    @include('partials.nav')
    <main id="content" class="max-w-4xl px-6 py-12 mx-auto">
        @include('admin.partials.admin-nav')

        <div class="flex items-center justify-between mt-8">
            <div>
                <h1 class="text-3xl font-semibold">Front desk</h1>
                <p class="mt-1 text-zinc-500">{{ today()->format('l, M j') }}</p>
            </div>
            <a href="{{ route('admin.reservations.create') }}"
               class="px-4 py-2 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">New booking</a>
        </div>

        @if (session('status'))
            <p role="status" class="p-4 mt-6 text-sm border rounded-md border-green-300 bg-green-50 text-green-900 dark:border-green-700 dark:bg-green-950 dark:text-green-200">
                {{ session('status') }}
            </p>
        @endif

        {{-- Coming in today --}}
        <h2 class="mt-10 text-lg font-semibold">Arriving ({{ $arrivals->count() }})</h2>
        <div class="mt-3 border divide-y rounded-lg border-zinc-200 divide-zinc-200 dark:border-zinc-700 dark:divide-zinc-700">
            @forelse ($arrivals as $reservation)
                @php $balance = round($reservation->total - $reservation->amountPaid(), 2); @endphp
                <a href="{{ route('admin.reservations.show', $reservation) }}" class="flex justify-between p-4 hover:bg-zinc-50 dark:hover:bg-zinc-800">
                    <span>
                        <span class="font-medium">{{ $reservation->guest_name }}</span>
                        <span class="text-zinc-500">{{ $reservation->bookings->where('status', '!=', 'cancelled')->map(function ($booking) { return $booking->room->name; })->join(', ') }}</span>
                    </span>
                    <span class="{{ $balance > 0 ? 'text-amber-600' : 'text-zinc-500' }}">
                        {{ $balance > 0 ? '$'.number_format($balance, 2).' due' : 'Paid' }}
                    </span>
                </a>
            @empty
                <p class="p-4 text-zinc-500">Nobody arriving today.</p>
            @endforelse
        </div>

        {{-- Checked in right now. The ones leaving today are marked --}}
        <h2 class="mt-10 text-lg font-semibold">Staying ({{ $staying->count() }})</h2>
        <div class="mt-3 border divide-y rounded-lg border-zinc-200 divide-zinc-200 dark:border-zinc-700 dark:divide-zinc-700">
            @forelse ($staying as $reservation)
                <a href="{{ route('admin.reservations.show', $reservation) }}" class="flex justify-between p-4 hover:bg-zinc-50 dark:hover:bg-zinc-800">
                    <span>
                        <span class="font-medium">{{ $reservation->guest_name }}</span>
                        <span class="text-zinc-500">{{ $reservation->bookings->where('status', '!=', 'cancelled')->map(function ($booking) { return $booking->room->name; })->join(', ') }}</span>
                    </span>
                    @if ($departures->contains($reservation))
                        <span class="text-amber-600">Leaving today</span>
                    @else
                        <span class="text-zinc-500">Leaves {{ $reservation->bookings->where('status', '!=', 'cancelled')->max('check_out')->format('M j') }}</span>
                    @endif
                </a>
            @empty
                <p class="p-4 text-zinc-500">Nobody checked in.</p>
            @endforelse
        </div>

        {{-- Rooms nobody has tonight --}}
        <h2 class="mt-10 text-lg font-semibold">Open tonight ({{ $openTonight->count() }})</h2>
        <p class="mt-3 text-zinc-600 dark:text-zinc-400">
            {{ $openTonight->isEmpty() ? 'Full tonight.' : $openTonight->pluck('name')->join(', ') }}
        </p>
    </main>
</body>
</html>
