<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'FAQ'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
    @include('partials.nav')
    <main class="max-w-3xl px-6 py-12 mx-auto">
        <h1 class="text-3xl font-semibold">Questions</h1>

        <div class="mt-8 divide-y divide-zinc-200 dark:divide-zinc-800">
            @foreach ($faqs as $faq)
                <div class="py-6">
                    <h2 class="font-semibold">{{ $faq->question }}</h2>
                    <p class="mt-2 text-zinc-600 dark:text-zinc-400">{{ $faq->answer }}</p>
                </div>
            @endforeach
        </div>
    </main>
</body>
</html>
