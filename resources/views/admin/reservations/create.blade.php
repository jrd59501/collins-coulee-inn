<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'New booking'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark-ok">
    @include('partials.nav')
    <main id="content" class="max-w-3xl px-6 py-12 mx-auto">
        <a href="{{ route('admin.front-desk') }}" class="text-sm text-zinc-500 hover:underline">Front desk</a>
        <h1 class="mt-4 text-3xl font-semibold">New booking</h1>

        {{-- Step 1: dates, guests, and an optional account lookup --}}
        <form method="GET" action="{{ route('admin.reservations.create') }}" class="flex flex-wrap items-end gap-4 mt-8">
            <label class="text-sm">
                Check-in
                <input type="date" name="check_in" value="{{ request('check_in', today()->toDateString()) }}" required
                       class="block px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
            </label>
            <label class="text-sm">
                Check-out
                <input type="date" name="check_out" value="{{ request('check_out', today()->addDay()->toDateString()) }}" required
                       class="block px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
            </label>
            <label class="text-sm">
                Guests per room
                <select name="guests" class="block px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
                    @for ($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}" @selected(request('guests', 2) == $i)>{{ $i }}</option>
                    @endfor
                </select>
            </label>
            <label class="text-sm">
                Find account by email
                <input type="email" name="find_email" value="{{ request('find_email') }}"
                       class="block px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
            </label>
            <button class="px-4 py-2 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">Search</button>
        </form>

        @if ($errors->any())
            <div role="alert" class="mt-4 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (request('find_email'))
            <p class="mt-4 text-sm {{ $foundGuest ? 'text-green-700 dark:text-green-400' : 'text-zinc-500' }}">
                {{ $foundGuest ? 'Found '.$foundGuest->name.'. Their info is filled in below.' : 'No account with that email.' }}
            </p>
        @endif

        {{-- Step 2: pick rooms and enter the guest --}}
        @if ($search)
            <form method="POST" action="{{ route('admin.reservations.store') }}" class="mt-8">
                @csrf
                <input type="hidden" name="check_in" value="{{ $search['check_in'] }}">
                <input type="hidden" name="check_out" value="{{ $search['check_out'] }}">
                <input type="hidden" name="guests" value="{{ $search['guests'] }}">

                <p class="font-medium">
                    {{ \Carbon\Carbon::parse($search['check_in'])->format('D, M j') }}
                    to {{ \Carbon\Carbon::parse($search['check_out'])->format('D, M j, Y') }},
                    {{ $search['nights'] }} {{ $search['nights'] == 1 ? 'night' : 'nights' }}
                </p>

                <div class="mt-3 border divide-y rounded-lg border-zinc-200 divide-zinc-200 dark:border-zinc-700 dark:divide-zinc-700">
                    @forelse ($rooms as $room)
                        <label class="flex items-center justify-between p-4 cursor-pointer hover:bg-zinc-50 dark:hover:bg-zinc-800">
                            <span class="flex items-center gap-3">
                                <input type="checkbox" name="room_ids[]" value="{{ $room->id }}" @checked(in_array($room->id, old('room_ids', [])))>
                                <span class="font-medium">{{ $room->name }}</span>
                                <span class="text-sm text-zinc-500">{{ $room->beds }} {{ $room->beds == 1 ? 'bed' : 'beds' }}, up to {{ $room->max_guests }}</span>
                            </span>
                            <span>${{ number_format($prices[$room->id]['subtotal'], 2) }}</span>
                        </label>
                    @empty
                        <p class="p-4 text-zinc-500">No rooms open for those dates.</p>
                    @endforelse
                </div>

                @if ($rooms->isNotEmpty())
                    <div class="grid gap-4 mt-6 sm:grid-cols-2">
                        <label class="text-sm">
                            Name
                            <input type="text" name="guest_name" value="{{ old('guest_name', $foundGuest?->name) }}" required
                                   class="block w-full px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
                        </label>
                        <label class="text-sm">
                            Phone
                            <input type="tel" name="guest_phone" value="{{ old('guest_phone') }}" required
                                   class="block w-full px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
                        </label>
                        <label class="text-sm">
                            Email (optional)
                            <input type="email" name="guest_email" value="{{ old('guest_email', $foundGuest?->email) }}"
                                   class="block w-full px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
                        </label>
                        <label class="text-sm">
                            Notes
                            <input type="text" name="notes" value="{{ old('notes') }}"
                                   class="block w-full px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
                        </label>
                    </div>

                    <button class="w-full px-4 py-3 mt-6 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">Book</button>
                @endif
            </form>
        @endif
    </main>
</body>
</html>
