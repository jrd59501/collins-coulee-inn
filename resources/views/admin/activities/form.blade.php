<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => $activity->exists ? $activity->name : 'New activity'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark-ok">
    @include('partials.nav')
    <main id="content" class="max-w-3xl px-6 py-12 mx-auto">
        @include('admin.partials.admin-nav')

        <h1 class="mt-8 text-3xl font-semibold">{{ $activity->exists ? $activity->name : 'New activity' }}</h1>

        @include('admin.partials.messages')

        {{-- Same form for adding and editing. exists means it's already saved --}}
        <form method="POST" action="{{ $activity->exists ? route('admin.activities.update', $activity) : route('admin.activities.store') }}" class="mt-6 space-y-4">
            @csrf
            @if ($activity->exists)
                @method('PUT')
            @endif

            @php $input = 'block w-full px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800'; @endphp

            <label class="block text-sm">Name
                <input type="text" name="name" value="{{ old('name', $activity->name) }}" required class="{{ $input }}">
            </label>

            <label class="block text-sm">Description
                <textarea name="description" rows="3" class="{{ $input }}">{{ old('description', $activity->description) }}</textarea>
            </label>

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block text-sm">Price per person ($)
                    <input type="number" name="price_per_person" step="0.01" min="0" value="{{ old('price_per_person', $activity->price_per_person) }}" required class="{{ $input }}">
                </label>
                <label class="block text-sm">Season
                    <input type="text" name="season" value="{{ old('season', $activity->season) }}" placeholder="Fall" required class="{{ $input }}">
                </label>
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="book_online" value="1" @checked(old('book_online', $activity->book_online))>
                Guests can book this online
            </label>

            <div class="grid gap-4 sm:grid-cols-3">
                <label class="block text-sm">Start times
                    <input type="text" name="start_times" value="{{ old('start_times', implode(', ', $activity->start_times ?? [])) }}" placeholder="09:00, 13:00" class="{{ $input }}">
                </label>
                <label class="block text-sm">Group size
                    <input type="number" name="capacity" min="1" value="{{ old('capacity', $activity->capacity) }}" class="{{ $input }}">
                </label>
                <label class="block text-sm">Length (minutes)
                    <input type="number" name="duration_minutes" min="15" value="{{ old('duration_minutes', $activity->duration_minutes) }}" class="{{ $input }}">
                </label>
            </div>

            <label class="block text-sm">Phone to book (if not online)
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $activity->contact_phone) }}" class="{{ $input }}">
            </label>

            <button class="w-full px-4 py-3 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">Save</button>
        </form>

        @if ($activity->exists)
            <form method="POST" action="{{ route('admin.activities.destroy', $activity) }}" class="mt-4"
                  onsubmit="return confirm(@js('Move '.$activity->name.' to the trash?'))">
                @csrf
                @method('DELETE')
                <button class="text-sm text-red-600 hover:underline">Delete activity</button>
            </form>

            {{-- Reviews, so the manager can remove bad ones --}}
            <h2 class="mt-10 text-lg font-semibold">Reviews ({{ $reviews->count() }})</h2>
            <div class="mt-3 border divide-y rounded-lg border-zinc-200 divide-zinc-200 dark:border-zinc-700 dark:divide-zinc-700">
                @forelse ($reviews as $review)
                    <div class="flex items-start justify-between gap-4 p-4 text-sm">
                        <div>
                            <span class="text-amber-500">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                            <span class="font-medium">{{ $review->user->name }}</span>
                            <p class="mt-1 text-zinc-600 dark:text-zinc-400">{{ $review->body }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}"
                              onsubmit="return confirm('Move this review to the trash?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </div>
                @empty
                    <p class="p-4 text-sm text-zinc-500">No reviews yet.</p>
                @endforelse
            </div>
        @endif
    </main>
</body>
</html>
