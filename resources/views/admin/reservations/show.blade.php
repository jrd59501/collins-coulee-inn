<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => $reservation->guest_name])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark-ok">
    @include('partials.nav')
    <main id="content" class="max-w-3xl px-6 py-12 mx-auto">
        <a href="{{ route('admin.front-desk') }}" class="text-sm text-zinc-500 hover:underline">Front desk</a>

        <div class="flex items-start justify-between mt-4">
            <div>
                <h1 class="text-3xl font-semibold">{{ $reservation->guest_name }}</h1>
                <p class="mt-1 text-zinc-500">
                    Reservation #{{ $reservation->id }}
                    @if ($reservation->guest_phone) &middot; {{ $reservation->guest_phone }} @endif
                    @if ($reservation->guest_email) &middot; {{ $reservation->guest_email }} @endif
                </p>
            </div>
            <span class="px-3 py-1 text-sm rounded-full bg-zinc-100 dark:bg-zinc-800">
                {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
            </span>
        </div>

        {{-- Links between a no-show and its rebooked stay --}}
        @if ($reservation->rebooked_from_id)
            <p class="mt-4 text-sm text-zinc-500">
                Rebooked from <a href="{{ route('admin.reservations.show', $reservation->rebooked_from_id) }}" class="underline">reservation #{{ $reservation->rebooked_from_id }}</a>.
                If they cancel, the inn keeps the deposit.
            </p>
        @endif
        @if ($rebookedTo)
            <p class="mt-4 text-sm text-zinc-500">
                Rebooked as <a href="{{ route('admin.reservations.show', $rebookedTo) }}" class="underline">reservation #{{ $rebookedTo->id }}</a>.
            </p>
        @endif

        @if ($reservation->notes)
            <p class="mt-4 text-sm text-zinc-600 dark:text-zinc-400">{{ $reservation->notes }}</p>
        @endif

        @if (session('status'))
            <p role="status" class="p-4 mt-6 text-sm border rounded-md border-green-300 bg-green-50 text-green-900 dark:border-green-700 dark:bg-green-950 dark:text-green-200">
                {{ session('status') }}
            </p>
        @endif

        @if ($errors->any())
            <div role="alert" class="mt-4 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="mt-6 border divide-y rounded-lg border-zinc-200 divide-zinc-200 dark:border-zinc-700 dark:divide-zinc-700">
            @foreach ($reservation->bookings as $booking)
                <div class="flex justify-between p-4 {{ $booking->status == 'cancelled' ? 'opacity-60' : '' }}">
                    <span>
                        <span class="font-medium">{{ $booking->room->name }}</span>
                        <span class="text-zinc-500">
                            {{ $booking->check_in->format('M j') }} to {{ $booking->check_out->format('M j') }},
                            {{ $booking->guests }} {{ $booking->guests == 1 ? 'guest' : 'guests' }}
                        </span>
                    </span>
                    <span class="{{ $booking->status == 'cancelled' ? 'line-through' : '' }}">${{ number_format($booking->total_price, 2) }}</span>
                </div>
            @endforeach
        </div>

        <div class="p-6 mt-6 space-y-1 text-sm border rounded-lg border-zinc-200 dark:border-zinc-700">
            @foreach ($reservation->charges as $charge)
                <p class="flex justify-between text-zinc-500"><span>{{ $charge->description }}</span><span>${{ number_format($charge->amount, 2) }}</span></p>
            @endforeach
            <p class="flex justify-between"><span>Total</span><span>${{ number_format($reservation->total, 2) }}</span></p>
            <p class="flex justify-between text-zinc-500"><span>Paid</span><span>${{ number_format($paid, 2) }}</span></p>
            <p class="flex justify-between font-semibold {{ $balance > 0 ? 'text-amber-600' : '' }}"><span>Balance</span><span>${{ number_format($balance, 2) }}</span></p>
        </div>

        {{-- Take money at the counter --}}
        @if ($balance > 0 && in_array($reservation->status, ['confirmed', 'checked_in']))
            <form method="POST" action="{{ route('admin.reservations.payments', $reservation) }}" class="flex flex-wrap items-end gap-4 mt-6">
                @csrf
                <label class="text-sm">
                    Amount
                    <input type="number" name="amount" step="0.01" min="0.01" max="{{ $balance }}" value="{{ $balance }}" required
                           class="block px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
                </label>
                <label class="text-sm">
                    Paid by
                    <select name="method" class="block px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
                        <option value="card">Card</option>
                        <option value="cash">Cash</option>
                    </select>
                </label>
                <button class="px-4 py-2 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">Mark paid</button>
            </form>
        @endif

        {{-- One-click extras for current stays. Prices come from Settings --}}
        @if (in_array($reservation->status, ['confirmed', 'checked_in']))
            <div class="flex gap-4 mt-6 text-sm">
                <form method="POST" action="{{ route('admin.reservations.charges', $reservation) }}">
                    @csrf
                    <input type="hidden" name="type" value="early_checkin">
                    <button class="px-3 py-2 border rounded-md border-zinc-300 dark:border-zinc-700">+ Early check-in ${{ number_format(\App\Models\Setting::get('early_checkin_fee', 25), 0) }}</button>
                </form>
                <form method="POST" action="{{ route('admin.reservations.charges', $reservation) }}">
                    @csrf
                    <input type="hidden" name="type" value="late_checkout">
                    <button class="px-3 py-2 border rounded-md border-zinc-300 dark:border-zinc-700">+ Late check-out ${{ number_format(\App\Models\Setting::get('late_checkout_fee', 25), 0) }}</button>
                </form>
            </div>
        @endif

        {{-- Check in once it's their day and nothing is owed --}}
        @if ($arrivesToday)
            <form method="POST" action="{{ route('admin.reservations.check-in', $reservation) }}" class="mt-6">
                @csrf
                <button @disabled(! $canCheckIn)
                        class="w-full px-4 py-3 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900 disabled:opacity-40">
                    {{ $canCheckIn ? 'Check in' : 'Take the balance to check in' }}
                </button>
            </form>
        @endif

        {{-- They didn't show. Keeps the deposit and opens the rooms back up --}}
        @if ($arrivesToday)
            <form method="POST" action="{{ route('admin.reservations.no-show', $reservation) }}" class="mt-3"
                  onsubmit="return confirm('Mark as no-show? The deposit is kept and the rooms open up.')">
                @csrf
                <button class="w-full px-4 py-2 text-sm text-red-600 border border-red-200 rounded-md dark:border-red-900">No-show</button>
            </form>
        @endif

        {{-- After reaching the guest, put them on new dates --}}
        @if ($reservation->status == 'no_show')
            <form method="POST" action="{{ route('admin.reservations.rebook', $reservation) }}" class="p-4 mt-6 border rounded-lg border-zinc-200 dark:border-zinc-700">
                @csrf
                <h2 class="font-semibold">Rebook</h2>
                <p class="mt-1 text-sm text-zinc-500">Same rooms. The deposit moves over and a ${{ number_format(\App\Models\Setting::get('rebooking_fee', 25), 0) }} fee is added.</p>
                <div class="flex flex-wrap items-end gap-4 mt-3">
                    <label class="text-sm">Check-in
                        <input type="date" name="check_in" value="{{ old('check_in') }}" min="{{ today()->toDateString() }}" required
                               class="block px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
                    </label>
                    <label class="text-sm">Check-out
                        <input type="date" name="check_out" value="{{ old('check_out') }}" required
                               class="block px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
                    </label>
                    <button class="px-4 py-2 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">Rebook</button>
                </div>
            </form>
        @endif

        @if ($reservation->status == 'checked_in')
            <form method="POST" action="{{ route('admin.reservations.check-out', $reservation) }}" class="mt-6">
                @csrf
                <button class="w-full px-4 py-3 border rounded-md border-zinc-300 dark:border-zinc-700">Check out</button>
            </form>
        @endif

        @include('partials.itinerary')

        {{-- Every payment and refund, newest first --}}
        @if ($reservation->payments->isNotEmpty())
            <h2 class="mt-10 font-semibold">Payments</h2>
            <div class="mt-3 text-sm border divide-y rounded-lg border-zinc-200 divide-zinc-200 dark:border-zinc-700 dark:divide-zinc-700">
                @foreach ($reservation->payments->sortByDesc('created_at') as $payment)
                    <div class="flex justify-between p-3">
                        <span>
                            {{ $payment->created_at->format('M j, g:i A') }}
                            <span class="text-zinc-500">{{ ucfirst($payment->type) }}, {{ $payment->method }}{{ $payment->note ? ', '.$payment->note : '' }}</span>
                        </span>
                        <span>{{ $payment->type == 'refund' ? '-' : '' }}${{ number_format($payment->amount, 2) }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </main>
</body>
</html>
