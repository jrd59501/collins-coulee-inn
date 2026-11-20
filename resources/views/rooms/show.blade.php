<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => $room->name])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
    @include('partials.nav')
    <main class="max-w-3xl px-6 py-12 mx-auto">
        {{-- Back to the rooms list, keeping the dates --}}
        <a href="{{ route('rooms.index', request()->only('check_in', 'check_out', 'guests')) }}"
           class="text-sm text-zinc-500 hover:underline">All rooms</a>

        <h1 class="mt-4 text-3xl font-semibold">{{ $room->name }}</h1>
        <p class="mt-1 text-zinc-500">
            {{ $room->beds }} {{ $room->beds == 1 ? 'bed' : 'beds' }}, up to {{ $room->max_guests }} guests
        </p>

        <p class="mt-6 text-zinc-700 dark:text-zinc-300">{{ $room->description }}</p>

        {{-- Same search form as the rooms page, but it stays on this room --}}
        <form method="GET" action="{{ route('rooms.show', $room) }}" class="flex flex-wrap items-end gap-4 mt-8">
            <label class="text-sm">
                Check-in
                <input type="date" name="check_in" value="{{ old('check_in', request('check_in')) }}"
                       min="{{ now()->toDateString() }}" required
                       class="block px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
            </label>

            <label class="text-sm">
                Check-out
                <input type="date" name="check_out" value="{{ old('check_out', request('check_out')) }}" required
                       class="block px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
            </label>

            <label class="text-sm">
                Guests
                <select name="guests"
                        class="block px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
                    {{-- Only goes up to how many people this room fits --}}
                    @for ($i = 1; $i <= $room->max_guests; $i++)
                        <option value="{{ $i }}" @selected(old('guests', request('guests', 2)) == $i)>{{ $i }}</option>
                    @endfor
                </select>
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

        @if ($search)
            <div class="p-6 mt-8 border rounded-lg border-zinc-200 dark:border-zinc-700">
                <p class="font-medium">
                    {{ \Carbon\Carbon::parse($search['check_in'])->format('D, M j') }}
                    to {{ \Carbon\Carbon::parse($search['check_out'])->format('D, M j, Y') }},
                    {{ $search['nights'] }} {{ $search['nights'] == 1 ? 'night' : 'nights' }}
                </p>

                @if ($available)
                    {{-- Lists every night and its price --}}
                    <ul class="mt-4 space-y-1 text-sm">
                        @foreach ($price['nights'] as $night)
                            <li class="flex justify-between">
                                <span>{{ \Carbon\Carbon::parse($night['date'])->format('D, M j') }}</span>
                                <span>${{ number_format($night['price'], 2) }}</span>
                            </li>
                        @endforeach
                    </ul>

                    {{-- Totals --}}
                    <div class="pt-4 mt-4 space-y-1 text-sm border-t border-zinc-200 dark:border-zinc-700">
                        <p class="flex justify-between"><span>Room</span><span>${{ number_format($price['subtotal'], 2) }}</span></p>
                        <p class="flex justify-between"><span>Lodging tax</span><span>${{ number_format($price['tax'], 2) }}</span></p>
                        <p class="flex justify-between font-semibold"><span>Total</span><span>${{ number_format($price['total'], 2) }}</span></p>
                        <p class="flex justify-between text-zinc-500"><span>Due now (20% deposit)</span><span>${{ number_format($price['deposit'], 2) }}</span></p>
                    </div>
                    {{-- Logged in guests can add the room. Everyone else gets sent to log in --}}
                    @auth
                        <form method="POST" action="{{ route('cart.store', $room) }}" class="mt-6">
                            @csrf
                            <input type="hidden" name="check_in" value="{{ $search['check_in'] }}">
                            <input type="hidden" name="check_out" value="{{ $search['check_out'] }}">
                            <input type="hidden" name="guests" value="{{ $search['guests'] }}">
                            <button class="w-full px-4 py-2 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">
                                Add to reservation
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="block w-full px-4 py-2 mt-6 text-center border rounded-md border-zinc-300 dark:border-zinc-700">
                            Log in to book
                        </a>
                    @endauth
                @else
                    <p class="mt-4 text-zinc-500">This room isn't open for these dates.</p>
                @endif
            </div>
        @endif
    </main>
</body>
</html>