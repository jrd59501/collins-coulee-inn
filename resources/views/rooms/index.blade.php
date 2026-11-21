@extends('layouts.site', ['title' => 'Rooms'])

@section('content')
    <main id="content" class="max-w-6xl px-6 py-12 mx-auto">
        <h1 class="text-4xl font-semibold font-display">Rooms</h1>

        {{-- Search form. GET puts the dates in the URL so refreshing keeps them --}}
        <form method="GET" action="{{ route('rooms.index') }}" class="flex flex-wrap items-end gap-4 p-5 mt-8 bg-white border rounded border-line">
            <label class="flex-1 text-sm min-w-36">Check-in
                <input type="date" name="check_in" value="{{ old('check_in', request('check_in')) }}" min="{{ now()->toDateString() }}" required
                       class="block w-full px-3 py-2 mt-1 border rounded border-line">
            </label>
            <label class="flex-1 text-sm min-w-36">Check-out
                <input type="date" name="check_out" value="{{ old('check_out', request('check_out')) }}" required
                       class="block w-full px-3 py-2 mt-1 border rounded border-line">
            </label>
            <label class="text-sm w-28">Guests
                <select name="guests" class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
                    @for ($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}" @selected(old('guests', request('guests', 2)) == $i)>{{ $i }}</option>
                    @endfor
                </select>
            </label>
            <button class="px-6 py-2 font-medium text-white rounded bg-barn hover:bg-barn-dark">Search</button>
        </form>

        @if ($errors->any())
            <div role="alert" class="mt-4 text-sm text-barn">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Spell out the stay so guests catch wrong dates before booking --}}
        @if ($search)
            <p class="mt-8 text-lg font-medium">
                {{ \Carbon\Carbon::parse($search['check_in'])->format('D, M j') }}
                to {{ \Carbon\Carbon::parse($search['check_out'])->format('D, M j, Y') }},
                {{ $search['nights'] }} {{ $search['nights'] == 1 ? 'night' : 'nights' }}
            </p>
        @endif

        <div class="grid gap-x-8 gap-y-12 mt-8 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($rooms as $room)
                {{-- Clicking the room goes to its page and brings the dates with it --}}
                <a href="{{ route('rooms.show', array_merge(['room' => $room], request()->only('check_in', 'check_out', 'guests'))) }}" class="group">
                    <img src="/images/{{ $room->photo() }}-small.webp" alt="{{ $room->name }}"
                         loading="lazy" class="object-cover w-full rounded aspect-[4/3]">

                    <div class="flex items-baseline justify-between gap-4 mt-3">
                        <h2 class="text-xl font-semibold font-display group-hover:text-barn">{{ $room->name }}</h2>
                        @if ($search)
                            <span class="font-medium whitespace-nowrap">${{ number_format($prices[$room->id]['subtotal'], 0) }}</span>
                        @else
                            <span class="text-sm whitespace-nowrap text-sage">from ${{ number_format($room->price_per_night, 0) }}</span>
                        @endif
                    </div>
                    <p class="text-sm text-sage">{{ $room->beds }} {{ $room->beds == 1 ? 'bed' : 'beds' }}, sleeps {{ $room->max_guests }}</p>
                    <p class="mt-2 text-sm leading-relaxed">{{ \Illuminate\Support\Str::limit($room->description, 110) }}</p>
                </a>
            @empty
                <p class="text-sage">No rooms are open for those dates. Try other dates or fewer guests.</p>
            @endforelse
        </div>
    </main>
@endsection
