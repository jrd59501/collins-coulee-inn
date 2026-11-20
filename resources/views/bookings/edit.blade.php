<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Change dates'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
    @include('partials.nav')
    <main class="max-w-3xl px-6 py-12 mx-auto">
        <a href="{{ route('reservations.show', $booking->reservation) }}" class="text-sm text-zinc-500 hover:underline">
            Reservation #{{ $booking->reservation_id }}
        </a>

        <h1 class="mt-4 text-3xl font-semibold">Change dates</h1>
        <p class="mt-1 text-zinc-500">
            {{ $booking->room->name }}, now {{ $booking->check_in->format('D, M j') }} to {{ $booking->check_out->format('D, M j, Y') }}
        </p>

        {{-- Picking dates reloads this page with the cost. Nothing changes until they confirm --}}
        <form method="GET" action="{{ route('bookings.edit', $booking) }}" class="flex flex-wrap items-end gap-4 mt-8">
            <label class="text-sm">
                Check-in
                <input type="date" name="check_in" value="{{ request('check_in', $booking->check_in->toDateString()) }}"
                       min="{{ now()->toDateString() }}" required
                       class="block px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
            </label>

            <label class="text-sm">
                Check-out
                <input type="date" name="check_out" value="{{ request('check_out', $booking->check_out->toDateString()) }}" required
                       class="block px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
            </label>

            <button class="px-4 py-2 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">
                Check dates
            </button>
        </form>

        @if ($errors->any())
            <div class="mt-4 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if ($preview && $preview['error'])
            <p class="mt-4 text-sm text-red-600">{{ $preview['error'] }}</p>
        @elseif ($preview)
            {{-- What the change costs, before they confirm --}}
            <div class="p-6 mt-8 space-y-1 text-sm border rounded-lg border-zinc-200 dark:border-zinc-700">
                <p class="mb-3 text-base font-medium">
                    {{ $preview['check_in']->format('D, M j') }} to {{ $preview['check_out']->format('D, M j, Y') }},
                    {{ $preview['new_nights'] }} {{ $preview['new_nights'] == 1 ? 'night' : 'nights' }}
                </p>
                <p class="flex justify-between text-zinc-500"><span>Room was</span><span>${{ number_format($preview['old_price'], 2) }}</span></p>
                <p class="flex justify-between"><span>Room now</span><span>${{ number_format($preview['new_price'], 2) }}</span></p>
                @if ($preview['fee'] > 0)
                    <p class="flex justify-between"><span>Fee for removed nights</span><span>${{ number_format($preview['fee'], 2) }}</span></p>
                @endif
                @if ($preview['extra_deposit'] > 0)
                    <p class="flex justify-between font-semibold"><span>Extra deposit due now</span><span>${{ number_format($preview['extra_deposit'], 2) }}</span></p>
                @endif
            </div>

            <form method="POST" action="{{ route('bookings.update', $booking) }}" class="mt-6">
                @csrf
                <input type="hidden" name="check_in" value="{{ $preview['check_in']->toDateString() }}">
                <input type="hidden" name="check_out" value="{{ $preview['check_out']->toDateString() }}">
                <button class="w-full px-4 py-3 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">
                    Confirm new dates
                </button>
            </form>
        @endif
    </main>
</body>
</html>
