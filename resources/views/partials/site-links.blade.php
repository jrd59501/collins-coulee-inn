{{-- The guest site's menu links. Used twice in the layout: once for phones, once for bigger screens.
     Each link is: route name => [label, which pages count as "here"] --}}
@php
    $links = [
        'rooms.index' => ['Rooms', 'rooms.*'],
        'activities.index' => ['Things to do', 'activities.*'],
        'gallery' => ['Photos', 'gallery'],
        'faq' => ['Questions', 'faq'],
    ];

    if (auth()->check()) {
        // Staff get the front desk. Guests get their bookings and cart
        if (auth()->user()->isStaff()) {
            $links['admin.front-desk'] = ['Front desk', 'admin.*'];
        } else {
            $links['reservations.index'] = ['My bookings', 'reservations.*'];
            $links['cart.index'] = ['Cart ('.count(session('cart', [])).')', 'cart.*'];
        }
        $links['account'] = ['Account', 'account'];
    } else {
        $links['login'] = ['Log in', 'login'];
    }
@endphp

@foreach ($links as $route => $link)
    {{-- aria-current tells screen readers which page you're on. The red text shows everyone else --}}
    <a href="{{ route($route) }}"
       @if (request()->routeIs($link[1])) aria-current="page" @endif
       class="block px-2 py-2 sm:px-0 sm:py-1 hover:text-barn {{ request()->routeIs($link[1]) ? 'text-barn font-medium' : '' }}">
        {{ $link[0] }}
    </a>
@endforeach

@auth
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="block w-full px-2 py-2 text-left sm:px-0 sm:py-1 hover:text-barn">Log out</button>
    </form>
@endauth
