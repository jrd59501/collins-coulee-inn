<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => $activity->name])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
    @include('partials.nav')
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
        {{-- Message after saving or deleting, like "Your review was saved." --}}
        @if (session('status'))
            <p class="p-3 mt-4 text-sm rounded-md bg-green-50 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                {{ session('status') }}
            </p>
        @endif

        {{-- @auth shows this part only to logged in users --}}
        @auth
            <form method="POST" action="{{ route('reviews.store', $activity) }}" class="p-5 mt-6 border rounded-lg border-zinc-200 dark:border-zinc-700">
                {{-- Hidden security code so other sites can't fake this form --}}
                @csrf

                <h3 class="font-medium">{{ $myReview ? 'Edit your review' : 'Write a review' }}</h3>

                {{-- Star rating: 5 radio buttons. old() keeps the choice if there was an error --}}
                <fieldset class="mt-3">
                    <legend class="text-sm">Rating</legend>
                    <div class="flex gap-4 mt-1">
                        @for ($i = 1; $i <= 5; $i++)
                            <label class="flex items-center gap-1">
                                <input type="radio" name="rating" value="{{ $i }}"
                                    @checked(old('rating', $myReview?->rating) == $i)>
                                {{ $i }} ★
                            </label>
                        @endfor
                    </div>
                    @error('rating')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </fieldset>

                <label for="body" class="block mt-4 text-sm">Your review</label>
                <textarea id="body" name="body" rows="4" maxlength="1000"
                    class="w-full p-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800">{{ old('body', $myReview?->body) }}</textarea>
                @error('body')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <button type="submit" class="px-4 py-2 mt-4 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">
                    {{ $myReview ? 'Update review' : 'Post review' }}
                </button>
            </form>

            {{-- Delete button, only if you already have a review --}}
            @if ($myReview)
                <form method="POST" action="{{ route('reviews.destroy', $myReview) }}" class="mt-2">
                    @csrf
                    {{-- HTML forms can only send GET or POST, so this tells Laravel to treat it as DELETE --}}
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-600 hover:underline">Delete your review</button>
                </form>
            @endif
        @else
            {{-- What visitors see instead of the form --}}
            <p class="mt-4 text-sm">
                <a href="{{ route('login') }}" class="underline">Log in</a> to write a review.
            </p>
        @endauth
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