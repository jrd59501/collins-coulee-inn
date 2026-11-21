{{-- Shared look for the error pages. Kept simple on purpose:
     no menu, no login checks, nothing that could break while something else is broken --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Collins Coulee Inn</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=zilla-slab:500,600,700|public-sans:400,500,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="flex flex-col min-h-screen font-body bg-frost text-ink antialiased">
    <nav class="border-b border-line" aria-label="Main">
        <div class="max-w-6xl px-6 py-5 mx-auto">
            <a href="/" class="text-xl font-semibold font-display">Collins Coulee Inn</a>
        </div>
    </nav>

    <main id="content" class="flex-1 w-full max-w-xl px-6 py-24 mx-auto">
        <p class="text-sm text-sage">@yield('code')</p>
        <h1 class="mt-2 text-4xl font-semibold font-display">@yield('title')</h1>
        <p class="mt-4 text-lg leading-relaxed">@yield('message')</p>

        <div class="flex flex-wrap gap-4 mt-8">
            @yield('actions')
            <a href="/" class="px-5 py-2 font-medium text-white rounded bg-barn hover:bg-barn-dark">Go to the home page</a>
        </div>
    </main>
</body>
</html>
