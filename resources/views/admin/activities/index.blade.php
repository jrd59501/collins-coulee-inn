<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Activities'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark-ok">
    @include('partials.nav')
    <main id="content" class="max-w-4xl px-6 py-12 mx-auto">
        @include('admin.partials.admin-nav')

        <div class="flex items-center justify-between mt-8">
            <h1 class="text-3xl font-semibold">Activities</h1>
            @if (auth()->user()->isManager())
                <a href="{{ route('admin.activities.create') }}"
                   class="px-4 py-2 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">New activity</a>
            @endif
        </div>

        @include('admin.partials.messages')

        <div class="mt-6 border divide-y rounded-lg border-zinc-200 divide-zinc-200 dark:border-zinc-700 dark:divide-zinc-700">
            @foreach ($activities as $activity)
                <div class="flex items-center justify-between p-4 {{ $activity->is_active ? '' : 'opacity-60' }}">
                    <div>
                        <span class="font-medium">{{ $activity->name }}</span>
                        <span class="text-sm text-zinc-500">
                            ${{ number_format($activity->price_per_person, 0) }}, {{ $activity->season }},
                            {{ $activity->book_online ? 'book online' : 'book by phone' }},
                            {{ $activity->reviews_count }} {{ $activity->reviews_count == 1 ? 'review' : 'reviews' }}
                        </span>
                    </div>

                    <div class="flex items-center gap-4 text-sm">
                        <form method="POST" action="{{ route('admin.activities.toggle', $activity) }}">
                            @csrf
                            <button class="text-zinc-500 hover:underline">{{ $activity->is_active ? 'Hide' : 'Show' }}</button>
                        </form>

                        @if (auth()->user()->isManager())
                            <a href="{{ route('admin.activities.edit', $activity) }}" class="text-zinc-500 hover:underline">Edit</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </main>
</body>
</html>
