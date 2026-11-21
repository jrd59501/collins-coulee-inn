<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Staff'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark-ok">
    @include('partials.nav')
    <main id="content" class="max-w-4xl px-6 py-12 mx-auto">
        @include('admin.partials.admin-nav')
        <h1 class="mt-8 text-3xl font-semibold">Staff</h1>

        @include('admin.partials.messages')

        @php $input = 'block w-full px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800'; @endphp

        <div class="mt-6 border divide-y rounded-lg border-zinc-200 divide-zinc-200 dark:border-zinc-700 dark:divide-zinc-700">
            @foreach ($staff as $person)
                <div class="flex items-center justify-between p-4">
                    <div>
                        <span class="font-medium">{{ $person->name }}</span>
                        <span class="text-sm text-zinc-500">{{ $person->email }}</span>
                    </div>

                    @if ($person->id == auth()->id())
                        <span class="text-sm text-zinc-500">Manager (you)</span>
                    @else
                        <div class="flex items-center gap-4 text-sm">
                            {{-- Pick a role, then press Save --}}
                            <form method="POST" action="{{ route('admin.staff.update', $person) }}" class="flex gap-2">
                                @csrf
                                @method('PUT')
                                <select name="role" aria-label="Role for {{ $person->name }}"
                                        class="px-2 py-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
                                    <option value="front_desk" @selected($person->role == 'front_desk')>Front desk</option>
                                    <option value="manager" @selected($person->role == 'manager')>Manager</option>
                                </select>
                                <button class="hover:underline">Save</button>
                            </form>
                            <form method="POST" action="{{ route('admin.staff.destroy', $person) }}"
                                  onsubmit="return confirm(@js('Remove staff access for '.$person->name.'?'))">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">Remove</button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <h2 class="mt-10 text-lg font-semibold">Add staff</h2>
        <form method="POST" action="{{ route('admin.staff.store') }}" class="grid gap-4 mt-3 sm:grid-cols-2">
            @csrf
            <label class="block text-sm">Email
                <input type="email" name="email" value="{{ old('email') }}" required class="{{ $input }}">
            </label>
            <label class="block text-sm">Role
                <select name="role" class="{{ $input }}">
                    <option value="front_desk">Front desk</option>
                    <option value="manager">Manager</option>
                </select>
            </label>
            <label class="block text-sm">Name (new accounts)
                <input type="text" name="name" value="{{ old('name') }}" class="{{ $input }}">
            </label>
            <label class="block text-sm">Password (new accounts)
                <input type="password" name="password" class="{{ $input }}">
            </label>
            <button class="px-4 py-2 text-white rounded-md sm:col-span-2 bg-zinc-900 dark:bg-white dark:text-zinc-900">Add staff</button>
        </form>
    </main>
</body>
</html>
