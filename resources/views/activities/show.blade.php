<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => $activity->name])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
    <main class="max-w-2xl px-6 py-12 mx-auto">
        <a href="{{ route('activities.index') }}" class="text-sm text-zinc-500 hover:text-zinc-900 dark:hover:text-zinc-100">
            Back to activities
        </a>

        <h1 class="mt-4 text-3xl font-semibold">{{ $activity->name }}</h1>

        {{-- Overall rating --}}
        <div class="flex items-center gap-2 mt-2">
            @if ($reviews->count() > 0)
                <span class="text-lg text-amber-500">
                    @for ($i = 1; $i <= 5; $i++)
                        {{ $i <= round($averageRating) ? '★' : '☆' }}
                    @endfor
                </span>
                <span>{{ number_format($averageRating, 1) }}</span>
                <span class="text-zinc-500">({{ $reviews->count() }} reviews)</span>
            @else
                <span class="text-zinc-500">No reviews yet</span>
            @endif
        </div>

        <div class="flex gap-6 mt-4 text-sm">
            <span class="font-medium">${{ number_format($activity->price_per_person, 0) }} per person</span>
            <span class="text-zinc-500">{{ $activity->season }}</span>
        </div>

        {{-- Full description --}}
        <p class="mt-6 leading-relaxed text-zinc-700 dark:text-zinc-300">{{ $activity->description }}</p>

        {{-- Reviews --}}
        <h2 class="mt-12 text-xl font-semibold">Reviews</h2>

        @forelse ($reviews as $review)
            <div class="py-5 border-b border-zinc-200 dark:border-zinc-700">
                <div class="flex items-center justify-between">
                    <span class="font-medium">{{ $review->user->name }}</span>
                    <span class="text-sm text-zinc-500">{{ $review->created_at->format('M j, Y') }}</span>
                </div>
                <div class="mt-1 text-amber-500">
                    @for ($i = 1; $i <= 5; $i++)
                        {{ $i <= $review->rating ? '★' : '☆' }}
                    @endfor
                </div>
                <p class="mt-2 text-zinc-700 dark:text-zinc-300">{{ $review->body }}</p>
            </div>
        @empty
            <p class="mt-4 text-zinc-500">Be the first to review this activity.</p>
        @endforelse
    </main>
</body>
</html>