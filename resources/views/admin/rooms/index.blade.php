<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Rooms'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark-ok">
    @include('partials.nav')
    <main id="content" class="max-w-4xl px-6 py-12 mx-auto">
        @include('admin.partials.admin-nav')
        <h1 class="mt-8 text-3xl font-semibold">Rooms</h1>

        @include('admin.partials.messages')

        <div class="mt-6 border divide-y rounded-lg border-zinc-200 divide-zinc-200 dark:border-zinc-700 dark:divide-zinc-700">
            @foreach ($rooms as $room)
                <a href="{{ route('admin.rooms.show', $room) }}" class="flex items-center justify-between p-4 hover:bg-zinc-50 dark:hover:bg-zinc-800">
                    <span>
                        <span class="font-medium">{{ $room->name }}</span>
                        <span class="text-sm text-zinc-500">{{ $room->blocks_count }} {{ $room->blocks_count == 1 ? 'repair' : 'repairs' }} logged</span>
                    </span>

                    {{-- Show the next unfixed repair, if there is one --}}
                    @if ($room->blocks->isNotEmpty())
                        @php $block = $room->blocks->first(); @endphp
                        <span class="text-sm text-amber-600">
                            Blocked {{ $block->start_date->format('M j') }} to {{ $block->end_date->format('M j') }}
                        </span>
                    @else
                        <span class="text-sm text-zinc-500">OK</span>
                    @endif
                </a>
            @endforeach
        </div>
    </main>
</body>
</html>
