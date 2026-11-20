{{-- The stay day by day. Used on the guest's reservation page and the front desk's --}}
@php $days = $reservation->itinerary(); @endphp

{{-- Only for stays that are still happening or done, not no-shows or cancelled ones --}}
@if (count($days) > 0 && in_array($reservation->status, ['pending', 'confirmed', 'checked_in', 'checked_out']))
    <h2 class="mt-10 text-lg font-semibold">Itinerary</h2>
    <div class="mt-3 border divide-y rounded-lg border-zinc-200 divide-zinc-200 dark:border-zinc-700 dark:divide-zinc-700">
        @foreach ($days as $date => $items)
            <div class="flex gap-6 p-4 text-sm">
                <span class="w-24 font-medium shrink-0">{{ \Carbon\Carbon::parse($date)->format('D, M j') }}</span>
                <div class="space-y-1">
                    @foreach ($items as $item)
                        <p>
                            <span class="inline-block w-20 text-zinc-500">{{ \Carbon\Carbon::parse($item['time'])->format('g:i A') }}</span>
                            {{ $item['text'] }}
                        </p>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endif
