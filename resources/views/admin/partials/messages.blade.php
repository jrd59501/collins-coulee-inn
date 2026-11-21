{{-- Green message after saving, red list if something was wrong --}}
@if (session('status'))
    <p role="status" class="p-4 mt-6 text-sm border rounded-md border-green-300 bg-green-50 text-green-900 dark:border-green-700 dark:bg-green-950 dark:text-green-200">
        {{ session('status') }}
    </p>
@endif

@if ($errors->any())
    <div role="alert" class="mt-4 text-sm text-red-600">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
