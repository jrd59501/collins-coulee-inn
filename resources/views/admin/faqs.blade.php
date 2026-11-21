<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'FAQ'])
</head>
<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark-ok">
    @include('partials.nav')
    <main id="content" class="max-w-3xl px-6 py-12 mx-auto">
        @include('admin.partials.admin-nav')
        <h1 class="mt-8 text-3xl font-semibold">FAQ</h1>

        @include('admin.partials.messages')

        @php $input = 'block w-full px-3 py-2 mt-1 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800'; @endphp

        {{-- Every question is its own little form. Order is the number box, lowest first --}}
        <div class="mt-6 space-y-4">
            @foreach ($faqs as $faq)
                <div class="p-4 border rounded-lg border-zinc-200 dark:border-zinc-700">
                    <form method="POST" action="{{ route('admin.faqs.update', $faq) }}" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="flex gap-3">
                            <input type="number" name="sort_order" value="{{ $faq->sort_order }}" min="0" title="Order" aria-label="Order"
                                   class="w-16 px-2 py-2 border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
                            <input type="text" name="question" value="{{ $faq->question }}" required aria-label="Question"
                                   class="flex-1 px-3 py-2 font-medium border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">
                        </div>
                        <textarea name="answer" rows="2" required aria-label="Answer"
                                  class="block w-full px-3 py-2 text-sm border rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800">{{ $faq->answer }}</textarea>
                        <button class="text-sm hover:underline">Save</button>
                    </form>
                    <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="mt-2"
                          onsubmit="return confirm('Move this question to the trash?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm text-red-600 hover:underline">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>

        <h2 class="mt-10 text-lg font-semibold">Add a question</h2>
        <form method="POST" action="{{ route('admin.faqs.store') }}" class="mt-3 space-y-3">
            @csrf
            <input type="text" name="question" placeholder="Question" required class="{{ $input }}">
            <textarea name="answer" rows="2" placeholder="Answer" required class="{{ $input }}"></textarea>
            <button class="px-4 py-2 text-white rounded-md bg-zinc-900 dark:bg-white dark:text-zinc-900">Add</button>
        </form>
    </main>
</body>
</html>
