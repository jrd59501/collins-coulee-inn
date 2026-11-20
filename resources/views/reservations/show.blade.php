<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Reservation #'.$reservation->id])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
    @include('partials.nav')
    <main class="max-w-3xl px-6 py-12 mx-auto">
        <h1 class="text-3xl font-semibold">Reservation #{{ $reservation->id }}</h1>

        {{-- Shows after they pay --}}
        @if (session('status'))
            <p class="p-4 mt-6 text-sm border rounded-md border-green-300 bg-green-50 text-green-900 dark:border-green-700 dark:bg-green-950 dark:text-green-200">
                {{ session('status') }}
            </p>
        @endif

        @if ($errors->any())
            <div class="mt-4 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Pending means it's held but not paid. Once the time runs out, the rooms open back up --}}
        @if ($reservation->status == 'pending' && $reservation->expires_at->isFuture())
            <p class="p-4 mt-6 text-sm border rounded-md border-amber-300 bg-amber-50 text-amber-900 dark:border-amber-700 dark:bg-amber-950 dark:text-amber-200">
                Your rooms are held for {{ $reservation->expires_at->diffForHumans(null, true) }}. Pay the deposit to keep them.
            </p>
        @elseif ($reservation->status == 'pending')
            <p class="p-4 mt-6 text-sm border rounded-md border-zinc-300 text-zinc-600 dark:border-zinc-700 dark:text-zinc-400">
                This hold ran out. <a href="{{ route('rooms.index') }}" class="underline">Book again</a>
            </p>
        @endif

        <div class="mt-6 space-y-4">
            @foreach ($reservation->bookings as $booking)
                <div class="flex items-start justify-between p-6 border rounded-lg border-zinc-200 dark:border-zinc-700">
                    <div>
                        <h2 class="font-semibold">{{ $booking->room->name }}</h2>
                        <p class="mt-1 text-sm">
                            {{ $booking->check_in->format('D, M j') }}
                            to {{ $booking->check_out->format('D, M j, Y') }}
                        </p>
                        <p class="text-sm text-zinc-500">{{ $booking->guests }} {{ $booking->guests == 1 ? 'guest' : 'guests' }}</p>
                    </div>
                    <p class="font-medium">${{ number_format($booking->total_price, 2) }}</p>
                </div>
            @endforeach
        </div>

        <div class="p-6 mt-6 space-y-1 text-sm border rounded-lg border-zinc-200 dark:border-zinc-700">
            <p class="flex justify-between"><span>Rooms</span><span>${{ number_format($reservation->subtotal, 2) }}</span></p>
            <p class="flex justify-between"><span>Lodging tax</span><span>${{ number_format($reservation->tax, 2) }}</span></p>
            <p class="flex justify-between font-semibold"><span>Total</span><span>${{ number_format($reservation->total, 2) }}</span></p>

            {{-- Before paying, show the deposit. After paying, show what's paid and what's left --}}
            @if ($paid > 0)
                <p class="flex justify-between text-zinc-500"><span>Paid</span><span>${{ number_format($paid, 2) }}</span></p>
                <p class="flex justify-between font-semibold"><span>Due at check-in</span><span>${{ number_format($balance, 2) }}</span></p>
            @else
                <p class="flex justify-between text-zinc-500"><span>Deposit (20%)</span><span>${{ number_format($reservation->deposit, 2) }}</span></p>
            @endif
        </div>

        {{-- Pay buttons only show while the rooms are still held --}}
        @if ($reservation->status == 'pending' && $reservation->expires_at->isFuture())
            <div class="flex gap-4 mt-6">
                <form method="POST" action="{{ route('payments.checkout', $reservation) }}" class="flex-1">
                    @csrf
                    <input type="hidden" name="type" value="deposit">
                    <button class="w-full px-4 py-3 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">
                        Pay deposit ${{ number_format($reservation->deposit, 2) }}
                    </button>
                </form>

                <form method="POST" action="{{ route('payments.checkout', $reservation) }}" class="flex-1">
                    @csrf
                    <input type="hidden" name="type" value="full">
                    <button class="w-full px-4 py-3 border rounded-md border-zinc-300 dark:border-zinc-700">
                        Pay in full ${{ number_format($reservation->total, 2) }}
                    </button>
                </form>
            </div>
        @endif
    </main>
</body>
</html>