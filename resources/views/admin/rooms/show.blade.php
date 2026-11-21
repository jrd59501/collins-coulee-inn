<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => $room->name])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark-ok">
    @include('partials.nav')
    <main id="content" class="max-w-3xl px-6 py-12 mx-auto">
        @include('admin.partials.admin-nav')
        <h1 class="mt-8 text-3xl font-semibold">{{ $room->name }}</h1>

        @include('admin.partials.messages')

        @php $input = 'block w-full px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800'; @endphp

        {{-- Block the room. If guests are booked in that window, list them and ask again --}}
        <form method="POST" action="{{ route('admin.rooms.blocks.store', $room) }}" class="p-4 mt-6 border rounded-lg border-zinc-200 dark:border-zinc-700">
            @csrf
            <h2 class="font-semibold">Block for repairs</h2>
            <div class="grid gap-4 mt-3 sm:grid-cols-2">
                <label class="text-sm">First day
                    <input type="date" name="start_date" value="{{ old('start_date', today()->toDateString()) }}" min="{{ today()->toDateString() }}" required class="{{ $input }}">
                </label>
                <label class="text-sm">Last day
                    <input type="date" name="end_date" value="{{ old('end_date', today()->toDateString()) }}" required class="{{ $input }}">
                </label>
                <label class="text-sm sm:col-span-2">What's wrong
                    <input type="text" name="reason" value="{{ old('reason') }}" placeholder="Heater not working" required class="{{ $input }}">
                </label>
            </div>

            @if (session('affected'))
                <div class="p-3 mt-4 text-sm border rounded-md border-amber-300 bg-amber-50 text-amber-900 dark:border-amber-700 dark:bg-amber-950 dark:text-amber-200">
                    <p class="font-medium">Bookings affected</p>
                    @foreach (session('affected') as $item)
                        <p><a href="{{ route('admin.reservations.show', $item['id']) }}" class="underline">{{ $item['text'] }}</a></p>
                    @endforeach
                </div>
                <input type="hidden" name="confirm" value="1">
                <button class="w-full px-4 py-2 mt-4 text-white bg-red-600 rounded-md">Block anyway</button>
            @else
                <button class="w-full px-4 py-2 mt-4 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">Block room</button>
            @endif
        </form>

        {{-- The log. Repeat problems are easy to spot here --}}
        <h2 class="mt-10 text-lg font-semibold">Maintenance log</h2>
        <div class="mt-3 border divide-y rounded-lg border-zinc-200 divide-zinc-200 dark:border-zinc-700 dark:divide-zinc-700">
            @forelse ($blocks as $block)
                <div class="p-4 text-sm">
                    <div class="flex justify-between">
                        <span class="font-medium">{{ $block->reason }}</span>
                        <span class="text-zinc-500">{{ $block->start_date->format('M j') }} to {{ $block->end_date->format('M j, Y') }}</span>
                    </div>
                    <p class="mt-1 text-zinc-500">Blocked by {{ $block->createdBy?->name ?? 'staff' }}</p>

                    @if ($block->fixed_at)
                        <p class="mt-1 text-green-700 dark:text-green-400">
                            Fixed {{ $block->fixed_at->format('M j') }} by {{ $block->fixedBy?->name ?? 'staff' }}{{ $block->fixed_note ? ': '.$block->fixed_note : '' }}
                        </p>
                    @else
                        <form method="POST" action="{{ route('admin.blocks.fix', $block) }}" class="flex gap-3 mt-3">
                            @csrf
                            <input type="text" name="fixed_note" placeholder="What was done (optional)"
                                   class="flex-1 px-3 py-2 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
                            <button class="px-4 py-2 border rounded-md border-zinc-300 dark:border-zinc-700">Mark fixed</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="p-4 text-sm text-zinc-500">No repairs yet.</p>
            @endforelse
        </div>
    </main>
</body>
</html>
