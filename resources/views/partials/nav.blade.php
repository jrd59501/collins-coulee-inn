<nav class="border-b border-zinc-200 dark:border-zinc-800">
    <div class="flex items-center justify-between max-w-4xl px-6 py-4 mx-auto text-sm">
        <a href="{{ route('home') }}" class="font-semibold">Collins Coulee Inn</a>

        <div class="flex items-center gap-6">
            <a href="{{ route('rooms.index') }}" class="hover:underline">Rooms</a>
            <a href="{{ route('activities.index') }}" class="hover:underline">Activities</a>
            <a href="{{ route('faq') }}" class="hover:underline">FAQ</a>

            {{-- Logged in: their bookings, the cart, and log out. Not logged in: log in --}}
            @auth
                {{-- Only staff see the front desk link --}}
                @if (auth()->user()->isStaff())
                    <a href="{{ route('admin.front-desk') }}" class="hover:underline">Front desk</a>
                @endif
                <a href="{{ route('reservations.index') }}" class="hover:underline">My bookings</a>
                <a href="{{ route('cart.index') }}" class="hover:underline">
                    Cart ({{ count(session('cart', [])) }})
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="hover:underline">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hover:underline">Log in</a>
            @endauth
        </div>
    </div>
</nav>