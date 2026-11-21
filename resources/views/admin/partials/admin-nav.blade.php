{{-- Links between the staff pages. Manager-only pages only show for managers --}}
@php
    $links = [
        'admin.front-desk' => 'Front desk',
        'admin.activities.index' => 'Activities',
        'admin.rooms.index' => 'Rooms',
    ];

    if (auth()->user()->isManager()) {
        $links['admin.faqs.index'] = 'FAQ';
        $links['admin.staff.index'] = 'Staff';
        $links['admin.settings.index'] = 'Settings';
        $links['admin.trash.index'] = 'Trash';
        $links['admin.reports.index'] = 'Reports';
    }
@endphp

{{-- Wraps onto a second line on phones instead of running off the screen --}}
<nav aria-label="Staff" class="flex flex-wrap text-sm border-b gap-x-6 gap-y-2 border-zinc-200 dark:border-zinc-800">
    @foreach ($links as $route => $label)
        @php
            // A tab is "here" on its own page and the pages under it,
            // like admin.rooms.index and admin.rooms.show. Bookings count as the front desk
            $here = request()->routeIs(str_replace('.index', '.*', $route))
                || ($route == 'admin.front-desk' && request()->routeIs('admin.reservations.*'));
        @endphp
        {{-- aria-current tells screen readers which page you're on. The dark underline shows everyone else --}}
        <a href="{{ route($route) }}"
           @if ($here) aria-current="page" @endif
           class="pb-3 -mb-px border-b-2 {{ $here ? 'border-zinc-900 dark:border-white font-medium' : 'border-transparent text-zinc-500 hover:text-zinc-900 dark:hover:text-white' }}">
            {{ $label }}
        </a>
    @endforeach
</nav>
