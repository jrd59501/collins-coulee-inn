@extends('layouts.site')

@section('content')
    <main id="content">
        {{-- Top of the page: the name, the wheat, and the date search --}}
        <section class="max-w-6xl px-6 pt-12 mx-auto">
            <h1 class="text-5xl font-semibold leading-none sm:text-7xl font-display">Collins Coulee Inn</h1>
            <p class="max-w-xl mt-4 text-lg text-sage">
                Fourteen rooms on a working wheat farm outside Collins, Montana, with the coulee out back and the Rocky Mountain Front to the west.
            </p>

            <img src="/images/round-barn-sunrise.webp" alt="The red round barn at sunrise"
                 class="object-cover object-right w-full mt-10 rounded aspect-[16/9] sm:aspect-[21/9]">

            {{-- Sits over the bottom of the photo --}}
            <form method="GET" action="{{ route('rooms.index') }}"
                  class="relative flex flex-wrap items-end gap-4 p-5 mt-4 bg-white border rounded shadow-sm sm:mx-10 sm:-mt-12 border-line">
                <label class="flex-1 text-sm min-w-36">Check-in
                    <input type="date" name="check_in" min="{{ today()->toDateString() }}" value="{{ today()->toDateString() }}" required
                           class="block w-full px-3 py-2 mt-1 border rounded border-line">
                </label>
                <label class="flex-1 text-sm min-w-36">Check-out
                    <input type="date" name="check_out" value="{{ today()->addDays(2)->toDateString() }}" required
                           class="block w-full px-3 py-2 mt-1 border rounded border-line">
                </label>
                <label class="text-sm w-28">Guests
                    <select name="guests" class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
                        @for ($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}" @selected($i == 2)>{{ $i }}</option>
                        @endfor
                    </select>
                </label>
                <button class="px-6 py-2 font-medium text-white rounded bg-barn hover:bg-barn-dark">Find a room</button>
            </form>
        </section>

        {{-- The farmhouse the rooms are in, then the four kinds of rooms. Each links to the rooms page --}}
        <section class="max-w-6xl px-6 mx-auto mt-24">
            <h2 class="text-3xl font-semibold font-display">Rooms</h2>
            <img src="/images/inn-front.webp" alt="The inn, a two-story gray farmhouse on the prairie"
                 loading="lazy" class="object-cover w-full mt-8 rounded aspect-[4/3] sm:aspect-[21/9]">
            <div class="grid gap-8 mt-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($roomKinds as $kind)
                    <a href="{{ route('rooms.index') }}" class="group">
                        <img src="/images/{{ $kind['room']->photo() }}-small.webp" alt="{{ $kind['label'] }}"
                             loading="lazy" class="object-cover w-full rounded aspect-[4/3]">
                        <h3 class="mt-3 text-lg font-semibold font-display group-hover:text-barn">{{ $kind['label'] }}</h3>
                        <p class="text-sm text-sage">Sleeps {{ $kind['room']->max_guests }}, from ${{ number_format($kind['from'], 0) }} a night</p>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- The farm in pictures. The barn gets the big spot --}}
        <section class="max-w-6xl px-6 mx-auto mt-24">
            <div class="flex items-baseline justify-between">
                <h2 class="text-3xl font-semibold font-display">The farm</h2>
                <a href="{{ route('gallery') }}" class="inline-block py-1 text-sm hover:text-barn">All photos</a>
            </div>
            <div class="grid gap-4 mt-8 sm:grid-cols-3 sm:grid-rows-2">
                <img src="/images/round-barn-plane.webp" alt="Crop duster flying over the round barn at sunset"
                     loading="lazy" class="object-cover w-full h-full rounded sm:col-span-2 sm:row-span-2">
                <img src="/images/coulee-spring-small.webp" alt="Creek winding through the coulee in spring"
                     loading="lazy" class="object-cover w-full h-full rounded aspect-[4/3] sm:aspect-auto">
                <img src="/images/gravel-road-small.webp" alt="Gravel road to the farm with the mountains behind"
                     loading="lazy" class="object-cover w-full h-full rounded aspect-[4/3] sm:aspect-auto">
            </div>
        </section>

        {{-- A few things to do --}}
        <section class="max-w-6xl px-6 mx-auto mt-24">
            <div class="flex items-baseline justify-between">
                <h2 class="text-3xl font-semibold font-display">Things to do</h2>
                <a href="{{ route('activities.index') }}" class="inline-block py-1 text-sm hover:text-barn">See all</a>
            </div>
            <div class="grid gap-8 mt-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($activities as $activity)
                    <a href="{{ route('activities.show', $activity) }}" class="group">
                        <img src="/images/{{ $activity->photo() }}-small.webp" alt="{{ $activity->name }}"
                             loading="lazy" class="object-cover w-full rounded aspect-[4/3]">
                        <h3 class="mt-3 text-lg font-semibold font-display group-hover:text-barn">{{ $activity->name }}</h3>
                        <p class="text-sm text-sage">${{ number_format($activity->price_per_person, 0) }} a person, {{ strtolower($activity->season) }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    </main>
@endsection
