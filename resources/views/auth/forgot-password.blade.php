@extends('layouts.site', ['title' => 'Forgot password'])

@section('content')
    <main id="content" class="max-w-sm px-6 py-16 mx-auto">
        <h1 class="text-4xl font-semibold font-display">Forgot password</h1>

        {{-- After sending: "We have emailed your password reset link." --}}
        @if (session('status'))
            <p role="status" class="mt-4 text-sm text-sage">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-4">
            @csrf
            <label class="block text-sm">Email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
            </label>

            @if ($errors->any())
                <p role="alert" class="text-sm text-barn">{{ $errors->first() }}</p>
            @endif

            <button class="w-full px-4 py-3 font-medium text-white rounded bg-barn hover:bg-barn-dark">Email me a reset link</button>
        </form>

        <p class="mt-6 text-sm"><a href="{{ route('login') }}" class="text-sage hover:text-ink">Back to log in</a></p>
    </main>
@endsection
