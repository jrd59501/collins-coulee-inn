@extends('layouts.site', ['title' => $activity->name])

@section('content')
    <main id="content" class="max-w-3xl px-6 py-12 mx-auto">
        <a href="{{ route('activities.index') }}" class="inline-block py-1 text-sm text-sage hover:text-ink">
            Back to activities
        </a>

        <img src="/images/{{ $activity->photo() }}.webp" alt="{{ $activity->name }}"
             class="object-cover w-full mt-4 rounded aspect-[16/9]">

        <h1 class="mt-8 text-4xl font-semibold font-display">{{ $activity->name }}</h1>

        {{-- Overall rating --}}
        <div class="flex items-center gap-2 mt-2">
            @if ($reviews->count() > 0)
                <span class="text-lg text-wheat">
                    @for ($i = 1; $i <= 5; $i++)
                        {{ $i <= round($averageRating) ? '★' : '☆' }}
                    @endfor
                </span>
                <span>{{ number_format($averageRating, 1) }}</span>
                <span class="text-sage">({{ $reviews->count() }} reviews)</span>
            @else
                <span class="text-sage">No reviews yet</span>
            @endif
        </div>

        <div class="flex gap-6 mt-4 text-sm">
            <span class="font-medium">${{ number_format($activity->price_per_person, 0) }} per person</span>
            <span class="text-sage">{{ $activity->season }}</span>
        </div>

        {{-- Full description --}}
        <p class="mt-6 leading-relaxed text-ink">{{ $activity->description }}</p>

        {{-- Booking. Online activities get a form, the rest say how to book --}}
        <div class="p-5 mt-8 border rounded border-line">
            @if (! $activity->book_online)
                <p class="font-medium">
                    @if ($activity->contact_phone)
                        Call {{ $activity->contact_phone }} to book.
                    @else
                        Ask the front desk to set this up.
                    @endif
                </p>
            @elseif (! auth()->check())
                <p><a href="{{ route('login') }}" class="underline">Log in</a> to book.</p>
            @elseif (auth()->user()->isStaff())
                <p>Add this to a guest's stay from their reservation at the <a href="{{ route('admin.front-desk') }}" class="underline">front desk</a>.</p>
            @elseif ($myStays->isEmpty())
                <p>Book a <a href="{{ route('rooms.index') }}" class="underline">room</a> first, then add this to your stay.</p>
            @else
                <h2 class="text-lg font-semibold font-display">Book</h2>
                <p class="mt-1 text-sm text-sage">
                    {{ implode(' or ', array_map(function ($time) { return \Carbon\Carbon::parse($time)->format('g:i A'); }, $activity->start_times ?? [])) }},
                    {{ $activity->duration_minutes }} minutes, up to {{ $activity->capacity }} people
                </p>

                @php $input = 'block w-full px-3 py-2 mt-1 border rounded border-line'; @endphp

                <form method="POST" action="{{ route('activity-bookings.store', $activity) }}" class="grid gap-4 mt-4 sm:grid-cols-2">
                    @csrf
                    <label class="text-sm sm:col-span-2">Stay
                        <select name="reservation_id" class="{{ $input }}">
                            @foreach ($myStays as $stay)
                                <option value="{{ $stay->id }}" @selected(old('reservation_id') == $stay->id)>
                                    {{ $stay->bookings->where('status', '!=', 'cancelled')->min('check_in')->format('M j') }}
                                    to {{ $stay->bookings->where('status', '!=', 'cancelled')->max('check_out')->format('M j, Y') }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm">Day
                        <input type="date" name="date" value="{{ old('date') }}" min="{{ today()->toDateString() }}" required class="{{ $input }}">
                    </label>
                    <label class="text-sm">Time
                        <select name="start_time" class="{{ $input }}">
                            @foreach ($activity->start_times ?? [] as $time)
                                <option value="{{ $time }}" @selected(old('start_time') == $time)>{{ \Carbon\Carbon::parse($time)->format('g:i A') }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm">People
                        <input type="number" name="people" value="{{ old('people', 2) }}" min="1" max="{{ $activity->capacity }}" required class="{{ $input }}">
                    </label>
                    <div class="flex items-end">
                        <button class="w-full px-4 py-2 font-medium text-white rounded bg-barn hover:bg-barn-dark">Add to my stay</button>
                    </div>
                </form>

                @if ($errors->hasAny(['reservation_id', 'date', 'start_time', 'people']))
                    <div class="mt-3 text-sm text-barn">
                        @foreach (['reservation_id', 'date', 'start_time', 'people'] as $field)
                            @error($field) <p>{{ $message }}</p> @enderror
                        @endforeach
                    </div>
                @endif
            @endif
        </div>

        {{-- Reviews --}}
        <h2 class="mt-12 text-2xl font-semibold font-display">Reviews</h2>
        {{-- Message after saving or deleting, like "Your review was saved." --}}
        @if (session('status'))
            <p role="status" class="p-3 mt-4 text-sm rounded bg-green-50 text-green-800">
                {{ session('status') }}
            </p>
        @endif

        {{-- Only guests who did this activity get the form --}}
        @if ($canReview)
            <form method="POST" action="{{ route('reviews.store', $activity) }}" class="p-5 mt-6 border rounded border-line">
                {{-- Hidden security code so other sites can't fake this form --}}
                @csrf

                <h3 class="font-medium">{{ $myReview ? 'Edit your review' : 'Write a review' }}</h3>

                {{-- Star rating: 5 radio buttons. old() keeps the choice if there was an error --}}
                <fieldset class="mt-3">
                    <legend class="text-sm">Rating</legend>
                    <div class="flex gap-4 mt-1">
                        @for ($i = 1; $i <= 5; $i++)
                            <label class="flex items-center gap-1">
                                <input type="radio" name="rating" value="{{ $i }}"
                                    @checked(old('rating', $myReview?->rating) == $i)>
                                {{ $i }} ★
                            </label>
                        @endfor
                    </div>
                    @error('rating')
                        <p class="mt-1 text-sm text-barn">{{ $message }}</p>
                    @enderror
                </fieldset>

                <label for="body" class="block mt-4 text-sm">Your review</label>
                <textarea id="body" name="body" rows="4" maxlength="1000"
                    class="w-full p-2 mt-1 border rounded border-line">{{ old('body', $myReview?->body) }}</textarea>
                @error('body')
                    <p class="mt-1 text-sm text-barn">{{ $message }}</p>
                @enderror

                <button type="submit" class="px-4 py-2 mt-4 font-medium text-white rounded bg-barn hover:bg-barn-dark">
                    {{ $myReview ? 'Update review' : 'Post review' }}
                </button>
            </form>

            {{-- Delete button, only if you already have a review --}}
            @if ($myReview)
                <form method="POST" action="{{ route('reviews.destroy', $myReview) }}" class="mt-2"
                      onsubmit="return confirm('Delete your review?')">
                    @csrf
                    {{-- HTML forms can only send GET or POST, so this tells Laravel to treat it as DELETE --}}
                    @method('DELETE')
                    <button type="submit" class="text-sm text-barn hover:underline">Delete your review</button>
                </form>
            @endif
        @else
            {{-- Everyone else sees this instead of the form --}}
            <p class="mt-4 text-sm text-sage">Reviews are from guests who did this activity.</p>
        @endif
        @forelse ($reviews as $review)
            <div class="py-5 border-b border-line">
                <div class="flex items-center justify-between">
                    <span class="font-medium">{{ $review->user->name }}</span>
                    <span class="text-sm text-sage">{{ $review->created_at->format('M j, Y') }}</span>
                </div>
                <div class="mt-1 text-wheat">
                    @for ($i = 1; $i <= 5; $i++)
                        {{ $i <= $review->rating ? '★' : '☆' }}
                    @endfor
                </div>
                <p class="mt-2 text-ink">{{ $review->body }}</p>
            </div>
        @empty
            <p class="mt-4 text-sage">Be the first to review this activity.</p>
        @endforelse
    </main>
@endsection
