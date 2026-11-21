<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Trash'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark-ok">
    @include('partials.nav')
    <main id="content" class="max-w-3xl px-6 py-12 mx-auto">
        @include('admin.partials.admin-nav')
        <h1 class="mt-8 text-3xl font-semibold">Trash</h1>

        @include('admin.partials.messages')

        {{-- One list per kind of thing. Each row shows when it'll be gone for good --}}
        @php
            $groups = [
                'Activities' => ['type' => 'activities', 'items' => $activities],
                'Reviews' => ['type' => 'reviews', 'items' => $reviews],
                'FAQ' => ['type' => 'faqs', 'items' => $faqs],
            ];
        @endphp

        @foreach ($groups as $title => $group)
            <h2 class="mt-10 text-lg font-semibold">{{ $title }} ({{ $group['items']->count() }})</h2>
            <div class="mt-3 border divide-y rounded-lg border-zinc-200 divide-zinc-200 dark:border-zinc-700 dark:divide-zinc-700">
                @forelse ($group['items'] as $item)
                    <div class="flex items-center justify-between gap-4 p-4 text-sm">
                        <div>
                            @if ($group['type'] == 'activities')
                                <span class="font-medium">{{ $item->name }}</span>
                            @elseif ($group['type'] == 'reviews')
                                <span class="font-medium">{{ $item->user->name }} on {{ $item->activity->name }}</span>
                                <span class="text-zinc-500">{{ \Illuminate\Support\Str::limit($item->body, 60) }}</span>
                            @else
                                <span class="font-medium">{{ $item->question }}</span>
                            @endif
                            <span class="block text-zinc-500">Gone for good {{ $item->deleted_at->addDays(30)->format('M j') }}</span>
                        </div>
                        <form method="POST" action="{{ route('admin.trash.restore', [$group['type'], $item->id]) }}">
                            @csrf
                            <button class="hover:underline">Restore</button>
                        </form>
                    </div>
                @empty
                    <p class="p-4 text-sm text-zinc-500">Nothing here.</p>
                @endforelse
            </div>
        @endforeach
    </main>
</body>
</html>
