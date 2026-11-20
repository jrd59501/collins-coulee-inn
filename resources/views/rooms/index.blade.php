<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Rooms'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
    @include('partials.nav')
    <main class="max-w-4xl px-6 py-12 mx-auto">
        <h1 class="text-3xl font-semibold">Rooms</h1>

        {{-- Search form. GET puts the dates in the URL so refreshing keeps them --}}
        <form method="GET" action="{{ route('rooms.index') }}" class="flex flex-wrap items-end gap-4 mt-8">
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
                    {{-- Makes options 1 through 6. Picks 2 if nothing was picked yet --}}
                    @for ($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}" @selected(old('guests', request('guests', 2)) == $i)>{{ $i }}</option>
                    @endfor
                </select>
            </label>

            <button class="px-4 py-2 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">
                Search
            </button>
        </form>

        {{-- Shows any errors, like if check-out is before check-in --}}
        @if ($errors->any())
            <div class="mt-4 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Shows the dates they picked, like "Fri, Nov 27 to Sun, Nov 29, 2026, 2 nights" --}}
        @if ($search)
            <p class="mt-6 font-medium">
                {{ \Carbon\Carbon::parse($search['check_in'])->format('D, M j') }}
                to {{ \Carbon\Carbon::parse($search['check_out'])->format('D, M j, Y') }},
                {{ $search['nights'] }} {{ $search['nights'] == 1 ? 'night' : 'nights' }}
            </p>
        @endif

        <div class="grid gap-6 mt-6 sm:grid-cols-2">
            @forelse ($rooms as $room)
                {{-- Clicking the card goes to the room page and brings the dates with it --}}
                <a href="{{ route('rooms.show', array_merge(['room' => $room], request()->only('check_in', 'check_out', 'guests'))) }}"
                   class="block p-6 transition border rounded-lg border-zinc-200 hover:border-zinc-400 dark:border-zinc-700 dark:hover:border-zinc-500">
                    <h2 class="text-lg font-semibold">{{ $room->name }}</h2>
                    <p class="mt-1 text-sm text-zinc-500">
                        {{ $room->beds }} {{ $room->beds == 1 ? 'bed' : 'beds' }}, up to {{ $room->max_guests }} guests
                    </p>

                    {{-- Cuts the description off at 90 characters --}}
                    <p class="mt-3 text-zinc-600 dark:text-zinc-400">
                        {{ \Illuminate\Support\Str::limit($room->description, 90) }}
                    </p>

                    {{-- If they searched, show the real price. If not, show the starting price --}}
                    <div class="mt-4 text-sm">
                        @if ($search)
                            <span class="font-medium">${{ number_format($prices[$room->id]['subtotal'], 2) }}</span>
                            <span class="text-zinc-500">+ tax</span>
                        @else
                            <span class="font-medium">From ${{ number_format($room->price_per_night, 0) }} / night</span>
                        @endif
                    </div>
                </a>
            @empty
                {{-- Only shows if no rooms came back --}}
                <p class="text-zinc-500">No rooms are open for those dates.</p>
            @endforelse
        </div>
    </main>
</body>
</html>