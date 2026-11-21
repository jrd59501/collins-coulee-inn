<!DOCTYPE html>
<html lang="en">
<head>
    {{-- The guest site's head. Light only, so no dark mode script here --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title.' - Collins Coulee Inn' : 'Collins Coulee Inn' }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=zilla-slab:500,600,700|public-sans:400,500,600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col min-h-screen font-body bg-frost text-ink antialiased">
    <nav class="border-b border-line">
        <div class="flex flex-wrap items-center justify-between max-w-6xl gap-4 px-6 py-5 mx-auto">
            <a href="{{ route('home') }}" class="text-xl font-semibold font-display">Collins Coulee Inn</a>

            <div class="flex flex-wrap items-center gap-6 text-sm">
                <a href="{{ route('rooms.index') }}" class="hover:text-barn">Rooms</a>
                <a href="{{ route('activities.index') }}" class="hover:text-barn">Things to do</a>
                <a href="{{ route('gallery') }}" class="hover:text-barn">Photos</a>
                <a href="{{ route('faq') }}" class="hover:text-barn">Questions</a>

                {{-- Logged in: staff get the front desk, guests get their bookings and cart. Not logged in: log in --}}
                @auth
                    @if (auth()->user()->isStaff())
                        <a href="{{ route('admin.front-desk') }}" class="hover:text-barn">Front desk</a>
                    @else
                        <a href="{{ route('reservations.index') }}" class="hover:text-barn">My bookings</a>
                        <a href="{{ route('cart.index') }}" class="hover:text-barn">Cart ({{ count(session('cart', [])) }})</a>
                    @endif
                    <a href="{{ route('account') }}" class="hover:text-barn">Account</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="hover:text-barn">Log out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-barn">Log in</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="flex-1">
        @yield('content')
    </div>

    <footer class="mt-24 border-t border-line">
        <div class="grid max-w-6xl gap-8 px-6 py-10 mx-auto text-sm sm:grid-cols-3 text-sage">
            <div>
                <p class="text-base font-semibold font-display text-ink">Collins Coulee Inn</p>
                <p class="mt-2">Collins, Montana</p>
                <p>(406) 555-0100</p>
            </div>
            <div>
                <p class="font-medium text-ink">Check-in 3 PM</p>
                <p>Check-out 11 AM</p>
            </div>
            <div class="flex flex-col gap-1">
                <a href="{{ route('rooms.index') }}" class="hover:text-ink">Rooms</a>
                <a href="{{ route('activities.index') }}" class="hover:text-ink">Things to do</a>
                <a href="{{ route('faq') }}" class="hover:text-ink">Questions</a>
            </div>
        </div>
    </footer>
</body>
</html>
