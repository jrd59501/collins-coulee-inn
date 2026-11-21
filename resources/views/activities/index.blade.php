@extends('layouts.site', ['title' => 'Things to do'])

@section('content')
    <main id="content" class="max-w-6xl px-6 py-12 mx-auto">
        <h1 class="text-4xl font-semibold font-display">Things to do</h1>

        <div class="grid gap-x-8 gap-y-12 mt-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($activities as $activity)
                {{-- The whole card is a link to that activity's page --}}
                <a href="{{ route('activities.show', $activity) }}" class="group">
                    <img src="/images/{{ $activity->photo() }}-small.webp" alt="{{ $activity->name }}"
                         loading="lazy" class="object-cover w-full rounded aspect-[4/3]">

                    <div class="flex items-baseline justify-between gap-4 mt-3">
                        <h2 class="text-xl font-semibold font-display group-hover:text-barn">{{ $activity->name }}</h2>
                        <span class="text-sm whitespace-nowrap">${{ number_format($activity->price_per_person, 0) }}</span>
                    </div>

                    {{-- Stars first, so people see the rating before anything else --}}
                    <p class="text-sm text-sage">
                        @if ($activity->reviews_count > 0)
                            <span class="text-wheat">
                                @for ($i = 1; $i <= 5; $i++)
                                    {{ $i <= round($activity->reviews_avg_rating) ? '★' : '☆' }}
                                @endfor
                            </span>
                            {{ number_format($activity->reviews_avg_rating, 1) }} ({{ $activity->reviews_count }}),
                        @endif
                        {{ $activity->season }}
                    </p>
                    <p class="mt-2 text-sm leading-relaxed">{{ \Illuminate\Support\Str::limit($activity->description, 110) }}</p>
                </a>
            @endforeach
        </div>
    </main>
@endsection
