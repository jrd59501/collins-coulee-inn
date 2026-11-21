@extends('layouts.site', ['title' => $room->name])

@section('content')
    <main id="content" class="max-w-5xl px-6 py-12 mx-auto">
        {{-- Back to the rooms list, keeping the dates --}}
        <a href="{{ route('rooms.index', request()->only('check_in', 'check_out', 'guests')) }}" class="inline-block py-1 text-sm text-sage hover:text-ink">All rooms</a>

        {{-- Big room photo on the left, the other 2 stacked on the right --}}
        @php($photos = $room->photos())
        <div class="grid grid-cols-2 gap-2 mt-4 sm:grid-cols-3 sm:grid-rows-2 sm:aspect-[2/1]">
            <img src="/images/{{ $photos[0] }}.webp" alt="{{ $room->name }}"
                 class="object-cover w-full h-full col-span-2 rounded aspect-[4/3] sm:aspect-auto sm:row-span-2">
            <img src="/images/{{ $photos[1] }}-small.webp" alt="{{ $room->name }}"
                 loading="lazy" class="object-cover w-full h-full rounded aspect-[4/3] sm:aspect-auto">
            <img src="/images/{{ $photos[2] }}-small.webp" alt="{{ $room->name }}"
                 loading="lazy" class="object-cover w-full h-full rounded aspect-[4/3] sm:aspect-auto">
        </div>

        <div class="grid gap-10 mt-10 lg:grid-cols-5">
            <div class="lg:col-span-3">
                <h1 class="text-4xl font-semibold font-display">{{ $room->name }}</h1>
                <p class="mt-1 text-sage">{{ $room->beds }} {{ $room->beds == 1 ? 'bed' : 'beds' }}, sleeps {{ $room->max_guests }}</p>
                <p class="max-w-prose mt-6 text-lg leading-relaxed">{{ $room->description }}</p>
            </div>

            {{-- Dates and price on the side, like most hotel sites --}}
            <div class="lg:col-span-2">
                <form method="GET" action="{{ route('rooms.show', $room) }}" class="p-5 bg-white border rounded border-line">
                    <div class="grid grid-cols-2 gap-3">
                        <label class="text-sm">Check-in
                            <input type="date" name="check_in" value="{{ old('check_in', request('check_in')) }}" min="{{ now()->toDateString() }}" required
                                   class="block w-full px-3 py-2 mt-1 border rounded border-line">
                        </label>
                        <label class="text-sm">Check-out
                            <input type="date" name="check_out" value="{{ old('check_out', request('check_out')) }}" required
                                   class="block w-full px-3 py-2 mt-1 border rounded border-line">
                        </label>
                    </div>
                    <label class="block mt-3 text-sm">Guests
                        <select name="guests" class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
                            {{-- Only goes up to how many people this room fits --}}
                            @for ($i = 1; $i <= $room->max_guests; $i++)
                                <option value="{{ $i }}" @selected(old('guests', request('guests', 2)) == $i)>{{ $i }}</option>
                            @endfor
                        </select>
                    </label>
                    <button class="w-full px-4 py-2 mt-4 border rounded border-ink hover:bg-ink hover:text-white">Check dates</button>

                    @if ($errors->any())
                        <div role="alert" class="mt-3 text-sm text-barn">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                </form>

                @if ($search)
                    <div class="p-5 mt-4 bg-white border rounded border-line">
                        <p class="font-medium">
                            {{ \Carbon\Carbon::parse($search['check_in'])->format('D, M j') }}
                            to {{ \Carbon\Carbon::parse($search['check_out'])->format('D, M j') }},
                            {{ $search['nights'] }} {{ $search['nights'] == 1 ? 'night' : 'nights' }}
                        </p>

                        @if ($available)
                            {{-- Every night listed so guests can see why weekends cost more --}}
                            <ul class="mt-4 space-y-1 text-sm">
                                @foreach ($price['nights'] as $night)
                                    <li class="flex justify-between">
                                        <span class="text-sage">{{ \Carbon\Carbon::parse($night['date'])->format('D, M j') }}</span>
                                        <span>${{ number_format($night['price'], 2) }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="pt-4 mt-4 space-y-1 text-sm border-t border-line">
                                <p class="flex justify-between"><span>Room</span><span>${{ number_format($price['subtotal'], 2) }}</span></p>
                                <p class="flex justify-between"><span>Lodging tax</span><span>${{ number_format($price['tax'], 2) }}</span></p>
                                <p class="flex justify-between text-base font-semibold"><span>Total</span><span>${{ number_format($price['total'], 2) }}</span></p>
                                <p class="flex justify-between text-sage"><span>Due now (20% deposit)</span><span>${{ number_format($price['deposit'], 2) }}</span></p>
                            </div>

                            @auth
                                {{-- Staff book for guests at the front desk, not with the guest cart --}}
                                @if (auth()->user()->isStaff())
                                    <a href="{{ route('admin.reservations.create') }}" class="block w-full px-4 py-3 mt-5 font-medium text-center text-white rounded bg-barn hover:bg-barn-dark">Book for a guest</a>
                                @else
                                <form method="POST" action="{{ route('cart.store', $room) }}" class="mt-5">
                                    @csrf
                                    <input type="hidden" name="check_in" value="{{ $search['check_in'] }}">
                                    <input type="hidden" name="check_out" value="{{ $search['check_out'] }}">
                                    <input type="hidden" name="guests" value="{{ $search['guests'] }}">
                                    <button class="w-full px-4 py-3 font-medium text-white rounded bg-barn hover:bg-barn-dark">Add to reservation</button>
                                </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="block w-full px-4 py-3 mt-5 font-medium text-center text-white rounded bg-barn hover:bg-barn-dark">Log in to book</a>
                            @endauth
                        @else
                            <p class="mt-3 text-sage">This room isn't open for these dates.</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </main>
@endsection
