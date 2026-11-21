@extends('layouts.site', ['title' => 'Log in'])

@section('content')
    <main id="content" class="max-w-sm px-6 py-16 mx-auto">
        <h1 class="text-4xl font-semibold font-display">Log in</h1>

        {{-- Shows after a password reset, like "Your password has been reset." --}}
        @if (session('status'))
            <p role="status" class="mt-4 text-sm text-sage">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-4">
            @csrf
            <label class="block text-sm">Email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
            </label>
            <label class="block text-sm">Password
                <input type="password" name="password" required autocomplete="current-password" class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1"> Remember me
            </label>

            @if ($errors->any())
                <p role="alert" class="text-sm text-barn">{{ $errors->first() }}</p>
            @endif

            <button class="w-full px-4 py-3 font-medium text-white rounded bg-barn hover:bg-barn-dark">Log in</button>
        </form>

        <div class="flex justify-between mt-6 text-sm">
            <a href="{{ route('password.request') }}" class="text-sage hover:text-ink">Forgot password?</a>
            <a href="{{ route('register') }}" class="text-sage hover:text-ink">Create an account</a>
        </div>
    </main>
@endsection
