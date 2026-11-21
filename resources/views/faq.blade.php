@extends('layouts.site', ['title' => 'FAQ'])

@section('content')
    <main id="content" class="max-w-3xl px-6 py-12 mx-auto">
        <h1 class="text-4xl font-semibold font-display">Questions</h1>

        <div class="mt-8 divide-y divide-line">
            @foreach ($faqs as $faq)
                <div class="py-6">
                    <h2 class="text-lg font-semibold font-display">{{ $faq->question }}</h2>
                    <p class="mt-2 text-sage">{{ $faq->answer }}</p>
                </div>
            @endforeach
        </div>
    </main>
@endsection
