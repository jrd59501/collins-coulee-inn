@extends('layouts.site', ['title' => 'Cart'])

@section('content')
    <main id="content" class="max-w-3xl px-6 py-12 mx-auto">
        <a href="{{ route('rooms.index') }}" class="inline-block py-1 text-sm text-sage hover:underline">Add another room</a>

        <h1 class="mt-4 text-4xl font-semibold font-display">Cart</h1>

        @if ($errors->any())
            <div role="alert" class="mt-4 text-sm text-barn">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (count($items) == 0)
            <p class="mt-8 text-sage">No rooms yet.</p>
        @else
            {{-- Warn them if the rooms don't all have the same dates --}}
            @if ($differentDates)
                <p class="p-4 mt-6 text-sm border rounded border-amber-300 bg-amber-50 text-amber-900">
                    Your rooms have different dates. Check them before you book.
                </p>
            @endif

            <div class="mt-6 space-y-4">
                @foreach ($items as $item)
                    <div class="flex items-start justify-between gap-4 p-6 bg-white border rounded border-line">
                        {{-- Small room photo so guests can see which room they picked.
                             alt is empty because the room name is right next to it --}}
                        <img src="/images/{{ $item['room']->photo() }}-small.webp" alt=""
                             class="hidden object-cover w-24 rounded sm:block aspect-[4/3] shrink-0">
                        <div class="flex-1">
                            <h2 class="text-lg font-semibold font-display">{{ $item['room']->name }}</h2>
                            <p class="mt-1 text-sm">
                                {{ \Carbon\Carbon::parse($item['check_in'])->format('D, M j') }}
                                to {{ \Carbon\Carbon::parse($item['check_out'])->format('D, M j, Y') }},
                                {{ count($item['price']['nights']) }} {{ count($item['price']['nights']) == 1 ? 'night' : 'nights' }}
                            </p>
                            <p class="text-sm text-sage">{{ $item['guests'] }} {{ $item['guests'] == 1 ? 'guest' : 'guests' }}</p>
                        </div>

                        <div class="text-right">
                            <p class="font-medium">${{ number_format($item['price']['subtotal'], 2) }}</p>
                            <form method="POST" action="{{ route('cart.destroy', $item['index']) }}">
                                @csrf
                                @method('DELETE')
                                <button class="mt-2 text-sm text-sage hover:underline">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Totals for all rooms together --}}
            <div class="p-6 mt-6 space-y-1 text-sm bg-white border rounded border-line">
                <p class="flex justify-between"><span>Rooms</span><span>${{ number_format($subtotal, 2) }}</span></p>
                <p class="flex justify-between"><span>Lodging tax</span><span>${{ number_format($tax, 2) }}</span></p>
                <p class="flex justify-between font-semibold"><span>Total</span><span>${{ number_format($total, 2) }}</span></p>
                <p class="flex justify-between text-sage"><span>Due now (20% deposit)</span><span>${{ number_format($deposit, 2) }}</span></p>
            </div>

            <form method="POST" action="{{ route('reservations.store') }}" class="mt-6">
                @csrf
                <button class="w-full px-4 py-3 font-medium text-white rounded bg-barn hover:bg-barn-dark">
                    Book
                </button>
            </form>
        @endif
    </main>
@endsection
