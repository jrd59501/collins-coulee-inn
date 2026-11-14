<!DOCTYPE html>
<html lang="en">
<head>
    {{-- Loads the site's CSS, fonts, and page title --}}
    @include('partials.head', ['title' => 'Activities'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
    <main class="max-w-4xl px-6 py-12 mx-auto">
        <h1 class="text-3xl font-semibold">Activities</h1>

        <div class="grid gap-6 mt-8 sm:grid-cols-2">
            {{-- Loop through each activity the controller sent --}}
            @foreach ($activities as $activity)
                <div class="p-6 border rounded-lg border-zinc-200 dark:border-zinc-700">
                    <div class="flex items-start justify-between gap-4">
                        <h2 class="text-lg font-semibold">{{ $activity->name }}</h2>
                        <span class="text-sm text-zinc-500">{{ $activity->season }}</span>
                    </div>

                    <p class="mt-2 text-zinc-600 dark:text-zinc-400">{{ $activity->description }}</p>

                    <div class="flex items-center justify-between mt-4 text-sm">
                        <span class="font-medium">${{ number_format($activity->price_per_person, 0) }} per person</span>

                        {{-- Show the average rating if there are reviews, or a note if not --}}
                        @if ($activity->reviews_count > 0)
                            <span>{{ number_format($activity->reviews_avg_rating, 1) }} stars ({{ $activity->reviews_count }})</span>
                        @else
                            <span class="text-zinc-500">No reviews yet</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </main>
</body>
</html>