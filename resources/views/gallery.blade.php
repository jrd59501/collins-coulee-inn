@extends('layouts.site', ['title' => 'Photos'])

@section('content')
    <main class="max-w-6xl px-6 py-12 mx-auto">
        <h1 class="text-4xl font-semibold font-display">Photos</h1>

        {{-- Columns let tall and wide photos stack without cropping. Click one for the full size --}}
        <div class="gap-4 mt-8 columns-1 sm:columns-2 lg:columns-3">
            @foreach ($photos as $file => $alt)
                <a href="/images/{{ $file }}.webp" target="_blank" class="block mb-4 break-inside-avoid">
                    <img src="/images/{{ $file }}-small.webp" alt="{{ $alt }}" loading="lazy" class="w-full rounded">
                </a>
            @endforeach
        </div>
    </main>
@endsection
