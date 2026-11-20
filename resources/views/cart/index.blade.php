<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Your reservation'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
    @include('partials.nav')
    <main class="max-w-3xl px-6 py-12 mx-auto">
        <a href="{{ route('rooms.index') }}" class="text-sm text-zinc-500 hover:underline">Add another room</a>

        <h1 class="mt-4 text-3xl font-semibold">Your reservation</h1>

        @if ($errors->any())
            <div class="mt-4 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (count($items) == 0)
            <p class="mt-8 text-zinc-500">No rooms yet.</p>
        @else
            {{-- Warn them if the rooms don't all have the same dates --}}
            @if ($differentDates)
                <p class="p-4 mt-6 text-sm border rounded-md border-amber-300 bg-amber-50 text-amber-900 dark:border-amber-700 dark:bg-amber-950 dark:text-amber-200">
                    Your rooms have different dates. Check them before you book.
                </p>
            @endif

            <div class="mt-6 space-y-4">
                @foreach ($items as $item)
                    <div class="flex items-start justify-between p-6 border rounded-lg border-zinc-200 dark:border-zinc-700">
                        <div>
                            <h2 class="font-semibold">{{ $item['room']->name }}</h2>
                            <p class="mt-1 text-sm">
                                {{ \Carbon\Carbon::parse($item['check_in'])->format('D, M j') }}
                                to {{ \Carbon\Carbon::parse($item['check_out'])->format('D, M j, Y') }},
                                {{ count($item['price']['nights']) }} {{ count($item['price']['nights']) == 1 ? 'night' : 'nights' }}
                            </p>
                            <p class="text-sm text-zinc-500">{{ $item['guests'] }} {{ $item['guests'] == 1 ? 'guest' : 'guests' }}</p>
                        </div>

                        <div class="text-right">
                            <p class="font-medium">${{ number_format($item['price']['subtotal'], 2) }}</p>
                            <form method="POST" action="{{ route('cart.destroy', $item['index']) }}">
                                @csrf
                                @method('DELETE')
                                <button class="mt-2 text-sm text-zinc-500 hover:underline">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Totals for all rooms together --}}
            <div class="p-6 mt-6 space-y-1 text-sm border rounded-lg border-zinc-200 dark:border-zinc-700">
                <p class="flex justify-between"><span>Rooms</span><span>${{ number_format($subtotal, 2) }}</span></p>
                <p class="flex justify-between"><span>Lodging tax</span><span>${{ number_format($tax, 2) }}</span></p>
                <p class="flex justify-between font-semibold"><span>Total</span><span>${{ number_format($total, 2) }}</span></p>
                <p class="flex justify-between text-zinc-500"><span>Due now (20% deposit)</span><span>${{ number_format($deposit, 2) }}</span></p>
            </div>

            <form method="POST" action="{{ route('reservations.store') }}" class="mt-6">
                @csrf
                <button class="w-full px-4 py-3 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">
                    Book
                </button>
            </form>
        @endif
    </main>
</body>
</html>