@extends('layouts.site', ['title' => 'Create an account'])

@section('content')
    <main id="content" class="max-w-sm px-6 py-16 mx-auto">
        <h1 class="text-4xl font-semibold font-display">Create an account</h1>

        <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-4">
            @csrf
            <label class="block text-sm">Name
                <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
            </label>
            <label class="block text-sm">Email
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
            </label>
            <label class="block text-sm">Password
                <input type="password" name="password" required autocomplete="new-password" class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
            </label>
            <label class="block text-sm">Password again
                <input type="password" name="password_confirmation" required autocomplete="new-password" class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
            </label>

            @if ($errors->any())
                <div role="alert" class="text-sm text-barn">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <button class="w-full px-4 py-3 font-medium text-white rounded bg-barn hover:bg-barn-dark">Create account</button>
        </form>

        <p class="mt-6 text-sm text-sage">Already have one? <a href="{{ route('login') }}" class="underline hover:text-ink">Log in</a></p>
    </main>
@endsection
