@extends('layouts.site', ['title' => 'Reservation #'.$reservation->id])

@section('content')
    <main id="content" class="max-w-3xl px-6 py-12 mx-auto">
        <h1 class="text-4xl font-semibold font-display">Reservation #{{ $reservation->id }}</h1>

        {{-- Shows after paying or cancelling --}}
        @if (session('status'))
            <p role="status" class="p-4 mt-6 text-sm border rounded border-green-300 bg-green-50 text-green-900">
                {{ session('status') }}
            </p>
        @endif

        @if ($errors->any())
            <div role="alert" class="mt-4 text-sm text-barn">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Pending means it's held but not paid. Once the time runs out, the rooms open back up --}}
        @if ($reservation->status == 'pending' && $reservation->expires_at->isFuture())
            <p class="p-4 mt-6 text-sm border rounded border-amber-300 bg-amber-50 text-amber-900">
                Your rooms are held for {{ $reservation->expires_at->diffForHumans(null, true) }}. Pay the deposit to keep them.
            </p>
        @elseif ($reservation->status == 'pending')
            <p class="p-4 mt-6 text-sm border rounded border-line text-sage">
                This hold ran out. <a href="{{ route('rooms.index') }}" class="underline">Book again</a>
            </p>
        @elseif ($reservation->status == 'cancelled')
            <p class="p-4 mt-6 text-sm border rounded border-line text-sage">
                This reservation is cancelled.
            </p>
        @endif

        <div class="mt-6 space-y-4">
            @foreach ($reservation->bookings as $booking)
                <div class="p-6 bg-white border rounded border-line {{ $booking->status == 'cancelled' ? 'opacity-60' : '' }}">
                    <div class="flex items-start justify-between">
                        <div>
                            <h2 class="text-lg font-semibold font-display">{{ $booking->room->name }}</h2>
                            <p class="mt-1 text-sm">
                                {{ $booking->check_in->format('D, M j') }}
                                to {{ $booking->check_out->format('D, M j, Y') }}
                            </p>
                            <p class="text-sm text-sage">{{ $booking->guests }} {{ $booking->guests == 1 ? 'guest' : 'guests' }}</p>
                        </div>

                        <div class="text-right">
                            {{-- Cancelled rooms get crossed out --}}
                            <p class="font-medium {{ $booking->status == 'cancelled' ? 'line-through' : '' }}">
                                ${{ number_format($booking->total_price, 2) }}
                            </p>
                            @if ($booking->status == 'cancelled')
                                <p class="mt-1 text-sm text-sage">Cancelled</p>
                            @endif
                        </div>
                    </div>

                    {{-- Cancel part. Shows the cost first so there are no surprises --}}
                    @if (isset($cancelInfo[$booking->id]))
                        @php
                            $info = $cancelInfo[$booking->id];
                            $confirmMessage = 'Cancel '.$booking->room->name.'?';
                            if ($info['refund'] > 0) {
                                $confirmMessage = $confirmMessage.' $'.number_format($info['refund'], 2).' goes back to your card.';
                            }
                        @endphp

                        <div class="flex items-center justify-between pt-4 mt-4 text-sm border-t border-line">
                            <span class="text-sage">
                                @if (! $info['is_late'])
                                    Free cancellation until {{ $info['free_until']->format('M j') }}
                                @elseif ($info['fee'] > 0)
                                    Cancelling now costs ${{ number_format($info['fee'], 2) }}
                                @else
                                    Cancelling now is free
                                @endif
                            </span>

                            <div class="flex items-center gap-4">
                                {{-- Paid rooms outside the 3 day window can move dates --}}
                                @if ($reservation->status == 'confirmed' && ! $info['is_late'])
                                    <a href="{{ route('bookings.edit', $booking) }}" class="text-sage hover:underline">Change dates</a>
                                @endif

                                <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm(@js($confirmMessage))">
                                    @csrf
                                    <button class="text-sage hover:underline">Cancel room</button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>


        {{-- Activities on this stay --}}
        @if ($reservation->activityBookings->isNotEmpty())
            <div class="mt-4 space-y-4">
                @foreach ($reservation->activityBookings as $activityBooking)
                    <div class="p-6 bg-white border rounded border-line {{ $activityBooking->status == 'cancelled' ? 'opacity-60' : '' }}">
                        <div class="flex items-start justify-between">
                            <div>
                                <h2 class="text-lg font-semibold font-display">{{ $activityBooking->activity->name }}</h2>
                                <p class="mt-1 text-sm">
                                    {{ $activityBooking->date->format('D, M j') }} at {{ \Carbon\Carbon::parse($activityBooking->start_time)->format('g:i A') }}
                                </p>
                                <p class="text-sm text-sage">{{ $activityBooking->people }} {{ $activityBooking->people == 1 ? 'person' : 'people' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium {{ $activityBooking->status == 'cancelled' ? 'line-through' : '' }}">${{ number_format($activityBooking->total_price, 2) }}</p>
                                @if ($activityBooking->status == 'cancelled')
                                    <p class="mt-1 text-sm text-sage">Cancelled</p>
                                @endif
                            </div>
                        </div>

                        @if (isset($activityCancelInfo[$activityBooking->id]))
                            @php $info = $activityCancelInfo[$activityBooking->id]; @endphp
                            <div class="flex items-center justify-between pt-4 mt-4 text-sm border-t border-line">
                                <span class="text-sage">
                                    {{ $info['is_late'] ? 'Cancelling now keeps your deposit' : 'Free cancellation until '.$info['free_until']->format('M j') }}
                                </span>
                                <form method="POST" action="{{ route('activity-bookings.cancel', $activityBooking) }}"
                                      onsubmit="return confirm(@js('Cancel '.$activityBooking->activity->name.'?'))">
                                    @csrf
                                    <button class="text-sage hover:underline">Cancel activity</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <div class="p-6 mt-6 space-y-1 text-sm bg-white border rounded border-line">
            <p class="flex justify-between"><span>Rooms</span><span>${{ number_format($reservation->subtotal, 2) }}</span></p>
            <p class="flex justify-between"><span>Lodging tax</span><span>${{ number_format($reservation->tax, 2) }}</span></p>
            @if ($activities > 0)
                <p class="flex justify-between"><span>Activities</span><span>${{ number_format($activities, 2) }}</span></p>
            @endif
            @foreach ($charges as $charge)
                <p class="flex justify-between"><span>{{ $charge->description }}</span><span>${{ number_format($charge->amount, 2) }}</span></p>
            @endforeach
            @if ($fees > 0)
                <p class="flex justify-between"><span>Fees</span><span>${{ number_format($fees, 2) }}</span></p>
            @endif
            <p class="flex justify-between font-semibold"><span>Total</span><span>${{ number_format($reservation->total, 2) }}</span></p>

            {{-- Before paying, show the deposit. After paying, show what's paid and what's left --}}
            @if ($paid > 0)
                <p class="flex justify-between text-sage"><span>Paid</span><span>${{ number_format($paid, 2) }}</span></p>
                <p class="flex justify-between font-semibold"><span>Due at check-in</span><span>${{ number_format($balance, 2) }}</span></p>
            @elseif ($reservation->status == 'pending')
                <p class="flex justify-between text-sage"><span>Deposit (20%)</span><span>${{ number_format($reservation->deposit, 2) }}</span></p>
            @endif
        </div>

        {{-- After adding nights, they may owe more deposit --}}
        @if ($depositOwed > 0)
            <form method="POST" action="{{ route('payments.checkout', $reservation) }}" class="mt-6">
                @csrf
                <input type="hidden" name="type" value="deposit">
                <button class="w-full px-4 py-3 font-medium text-white rounded bg-barn hover:bg-barn-dark">
                    Pay extra deposit ${{ number_format($depositOwed, 2) }}
                </button>
            </form>
        @endif

        {{-- Pay buttons only show while the rooms are still held --}}
        @if ($reservation->status == 'pending' && $reservation->expires_at->isFuture())
            <div class="flex gap-4 mt-6">
                <form method="POST" action="{{ route('payments.checkout', $reservation) }}" class="flex-1">
                    @csrf
                    <input type="hidden" name="type" value="deposit">
                    <button class="w-full px-4 py-3 font-medium text-white rounded bg-barn hover:bg-barn-dark">
                        Pay deposit ${{ number_format($reservation->deposit, 2) }}
                    </button>
                </form>

                <form method="POST" action="{{ route('payments.checkout', $reservation) }}" class="flex-1">
                    @csrf
                    <input type="hidden" name="type" value="full">
                    <button class="w-full px-4 py-3 border rounded border-line">
                        Pay in full ${{ number_format($reservation->total, 2) }}
                    </button>
                </form>
            </div>
        @endif

        @include('partials.itinerary')
    </main>
@endsection
