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

<div class="flex gap-6 text-sm border-b border-zinc-200 dark:border-zinc-800">
    @foreach ($links as $route => $label)
        <a href="{{ route($route) }}"
           class="pb-3 -mb-px border-b-2 {{ request()->routeIs($route) ? 'border-zinc-900 dark:border-white font-medium' : 'border-transparent text-zinc-500 hover:text-zinc-900 dark:hover:text-white' }}">
            {{ $label }}
        </a>
    @endforeach
</div>
