{{-- Top bar on the staff pages. The staff links are in admin/partials/admin-nav --}}
{{-- Hidden until you press Tab. Lets keyboard users jump past the menu --}}
<a href="#content" class="sr-only focus:not-sr-only focus:absolute focus:top-3 focus:left-3 focus:z-20 focus:px-4 focus:py-2 focus:bg-white focus:text-zinc-900 focus:rounded focus:shadow">Skip to content</a>

<nav class="border-b border-zinc-200 dark:border-zinc-800" aria-label="Main">
    <div class="flex items-center justify-between max-w-4xl gap-4 px-6 py-4 mx-auto text-sm">
        <a href="{{ route('home') }}" class="font-semibold">Collins Coulee Inn</a>

        <div class="flex items-center gap-6">
            <a href="{{ route('account') }}" class="py-1 hover:underline">Account</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="py-1 hover:underline">Log out</button>
            </form>
        </div>
    </div>
</nav>
