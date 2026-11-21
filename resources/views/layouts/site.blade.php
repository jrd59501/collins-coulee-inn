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
    {{-- Hidden until you press Tab. Lets keyboard users jump past the menu --}}
    <a href="#content" class="sr-only focus:not-sr-only focus:absolute focus:top-3 focus:left-3 focus:z-20 focus:px-4 focus:py-2 focus:bg-white focus:rounded focus:shadow">Skip to content</a>

    <nav class="border-b border-line" aria-label="Main">
        <div class="flex items-center justify-between max-w-6xl gap-4 px-6 py-5 mx-auto">
            <a href="{{ route('home') }}" class="text-xl font-semibold font-display">Collins Coulee Inn</a>

            {{-- Phones: the links fold into a Menu button so they don't wrap into messy rows --}}
            <details class="relative sm:hidden">
                <summary class="px-3 py-2 text-sm list-none border rounded cursor-pointer border-line">Menu</summary>
                <div class="absolute right-0 z-10 flex flex-col w-52 p-2 mt-2 text-sm bg-white border rounded shadow-sm border-line">
                    @include('partials.site-links')
                </div>
            </details>

            {{-- Bigger screens: the links in one row --}}
            <div class="items-center hidden gap-6 text-sm sm:flex">
                @include('partials.site-links')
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
