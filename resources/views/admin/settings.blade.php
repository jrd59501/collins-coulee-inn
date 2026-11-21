<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Settings'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark-ok">
    @include('partials.nav')
    <main id="content" class="max-w-3xl px-6 py-12 mx-auto">
        @include('admin.partials.admin-nav')
        <h1 class="mt-8 text-3xl font-semibold">Settings</h1>

        @include('admin.partials.messages')

        @php $input = 'block w-full px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800'; @endphp

        {{-- Money rules. Changes only apply to bookings made after saving --}}
        <form method="POST" action="{{ route('admin.settings.update') }}" class="grid gap-4 mt-6 sm:grid-cols-2">
            @csrf
            @method('PUT')
            @foreach ($labels as $key => $label)
                <label class="block text-sm">{{ $label }}
                    <input type="number" name="{{ $key }}" step="0.01" min="0" value="{{ old($key, $values[$key]) }}" required class="{{ $input }}">
                </label>
            @endforeach
            <button class="px-4 py-2 text-white rounded-md sm:col-span-2 bg-zinc-900 dark:bg-white dark:text-zinc-900">Save settings</button>
        </form>

        {{-- Seasons that cost more, like hunting season --}}
        <h2 class="mt-12 text-lg font-semibold">Seasons</h2>
        <div class="mt-3 space-y-3">
            @foreach ($seasons as $season)
                <div class="flex flex-wrap items-end gap-3 p-4 border rounded-lg border-zinc-200 dark:border-zinc-700">
                    <form method="POST" action="{{ route('admin.seasons.update', $season) }}" class="flex flex-wrap items-end gap-3">
                        @csrf
                        @method('PUT')
                        <label class="text-sm">Name
                            <input type="text" name="name" value="{{ $season->name }}" required class="{{ $input }}">
                        </label>
                        <label class="text-sm">Starts
                            <input type="date" name="start_date" value="{{ $season->start_date->toDateString() }}" required class="{{ $input }}">
                        </label>
                        <label class="text-sm">Ends
                            <input type="date" name="end_date" value="{{ $season->end_date->toDateString() }}" required class="{{ $input }}">
                        </label>
                        <label class="text-sm">Extra %
                            <input type="number" name="percent_increase" value="{{ $season->percent_increase }}" min="0" max="100" required class="w-20 {{ $input }}">
                        </label>
                        <button class="px-3 py-2 text-sm hover:underline">Save</button>
                    </form>
                    <form method="POST" action="{{ route('admin.seasons.destroy', $season) }}"
                          onsubmit="return confirm(@js('Remove the '.$season->name.' season?'))">
                        @csrf
                        @method('DELETE')
                        <button class="px-3 py-2 text-sm text-red-600 hover:underline">Remove</button>
                    </form>
                </div>
            @endforeach
        </div>

        <form method="POST" action="{{ route('admin.seasons.store') }}" class="flex flex-wrap items-end gap-3 mt-4">
            @csrf
            <label class="text-sm">Name
                <input type="text" name="name" placeholder="Hunting season" required class="{{ $input }}">
            </label>
            <label class="text-sm">Starts
                <input type="date" name="start_date" required class="{{ $input }}">
            </label>
            <label class="text-sm">Ends
                <input type="date" name="end_date" required class="{{ $input }}">
            </label>
            <label class="text-sm">Extra %
                <input type="number" name="percent_increase" value="15" min="0" max="100" required class="w-20 {{ $input }}">
            </label>
            <button class="px-4 py-2 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">Add season</button>
        </form>
    </main>
</body>
</html>
