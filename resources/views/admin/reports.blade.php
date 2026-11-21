<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Reports'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark-ok">
    @include('partials.nav')
    <main id="content" class="max-w-4xl px-6 py-12 mx-auto">
        @include('admin.partials.admin-nav')

        <div class="flex items-center justify-between mt-8">
            <h1 class="text-3xl font-semibold">{{ $month->format('F Y') }}</h1>
            {{-- Pick a month, then press Show. The page only changes when you ask it to --}}
            <form method="GET" action="{{ route('admin.reports.index') }}" class="flex gap-2">
                <input type="month" name="month" value="{{ $month->format('Y-m') }}" aria-label="Month"
                       class="px-3 py-2 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
                <button class="px-4 py-2 text-sm border rounded-md border-zinc-300 dark:border-zinc-700">Show</button>
            </form>
        </div>

        {{-- The three big numbers --}}
        <div class="grid gap-4 mt-8 sm:grid-cols-3">
            <div class="p-5 border rounded-lg border-zinc-200 dark:border-zinc-700">
                <p class="text-sm text-zinc-500">Money in</p>
                <p class="mt-1 text-2xl font-semibold">${{ number_format($totalIn, 2) }}</p>
            </div>
            <div class="p-5 border rounded-lg border-zinc-200 dark:border-zinc-700">
                <p class="text-sm text-zinc-500">Refunds</p>
                <p class="mt-1 text-2xl font-semibold">${{ number_format($refunds, 2) }}</p>
            </div>
            <div class="p-5 border rounded-lg border-zinc-200 dark:border-zinc-700">
                <p class="text-sm text-zinc-500">Occupancy</p>
                <p class="mt-1 text-2xl font-semibold">{{ $occupancy }}%</p>
                <p class="text-sm text-zinc-500">{{ $nightsSold }} of {{ $nightsPossible }} room nights</p>
            </div>
        </div>

        <div class="grid gap-8 mt-10 sm:grid-cols-3">
            <div>
                <h2 class="font-semibold">How it was paid</h2>
                <div class="mt-3 space-y-1 text-sm">
                    @foreach ($byMethod as $label => $amount)
                        <p class="flex justify-between"><span>{{ $label }}</span><span>${{ number_format($amount, 2) }}</span></p>
                    @endforeach
                    <p class="flex justify-between text-zinc-500"><span>Extras added</span><span>${{ number_format($extras, 2) }}</span></p>
                </div>
            </div>

            <div>
                <h2 class="font-semibold">Top rooms</h2>
                <div class="mt-3 space-y-1 text-sm">
                    @forelse ($topRooms as $name => $nights)
                        <p class="flex justify-between"><span>{{ $name }}</span><span>{{ $nights }} {{ $nights == 1 ? 'night' : 'nights' }}</span></p>
                    @empty
                        <p class="text-zinc-500">No stays this month.</p>
                    @endforelse
                </div>
            </div>

            <div>
                <h2 class="font-semibold">Top activities</h2>
                <div class="mt-3 space-y-1 text-sm">
                    @forelse ($topActivities as $activity)
                        <p class="flex justify-between"><span>{{ $activity['name'] }}</span><span>{{ $activity['people'] }} {{ $activity['people'] == 1 ? 'person' : 'people' }}</span></p>
                    @empty
                        <p class="text-zinc-500">No activities this month.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </main>
</body>
</html>
