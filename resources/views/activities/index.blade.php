<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Activities'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
    @include('partials.nav')
    <main class="max-w-4xl px-6 py-12 mx-auto">
        <h1 class="text-3xl font-semibold">Activities</h1>

        <div class="grid gap-6 mt-8 sm:grid-cols-2">
            @foreach ($activities as $activity)
                {{-- The whole card is a link to that activity's page --}}
                <a href="{{ route('activities.show', $activity) }}"
                   class="block p-6 transition border rounded-lg border-zinc-200 hover:border-zinc-400 dark:border-zinc-700 dark:hover:border-zinc-500">

                    <h2 class="text-lg font-semibold">{{ $activity->name }}</h2>

                    {{-- Stars first, so people see the rating before anything else --}}
                    <div class="flex items-center gap-2 mt-1 text-sm">
                        @if ($activity->reviews_count > 0)
                            <span class="text-amber-500">
                                {{-- Show a filled star for each point of the rounded average, empty for the rest --}}
                                @for ($i = 1; $i <= 5; $i++)
                                    {{ $i <= round($activity->reviews_avg_rating) ? '★' : '☆' }}
                                @endfor
                            </span>
                            <span>{{ number_format($activity->reviews_avg_rating, 1) }}</span>
                            <span class="text-zinc-500">({{ $activity->reviews_count }})</span>
                        @else
                            <span class="text-zinc-500">No reviews yet</span>
                        @endif
                    </div>

                    {{-- Only the first 80 characters of the description --}}
                    <p class="mt-3 text-zinc-600 dark:text-zinc-400">
                        {{ \Illuminate\Support\Str::limit($activity->description, 80) }}
                    </p>

                    <div class="flex justify-between mt-4 text-sm">
                        <span class="font-medium">${{ number_format($activity->price_per_person, 0) }} per person</span>
                        <span class="text-zinc-500">{{ $activity->season }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </main>
</body>
</html>