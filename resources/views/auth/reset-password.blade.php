@extends('layouts.site', ['title' => 'Reset password'])

@section('content')
    <main id="content" class="max-w-sm px-6 py-16 mx-auto">
        <h1 class="text-4xl font-semibold font-display">New password</h1>

        <form method="POST" action="{{ route('password.update') }}" class="mt-8 space-y-4">
            @csrf
            {{-- The token from the email link proves they own the email --}}
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <label class="block text-sm">Email
                <input type="email" name="email" value="{{ old('email', $request->email) }}" required class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
            </label>
            <label class="block text-sm">New password
                <input type="password" name="password" required autocomplete="new-password" class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
            </label>
            <label class="block text-sm">New password again
                <input type="password" name="password_confirmation" required autocomplete="new-password" class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
            </label>

            @if ($errors->any())
                <div role="alert" class="text-sm text-barn">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <button class="w-full px-4 py-3 font-medium text-white rounded bg-barn hover:bg-barn-dark">Save new password</button>
        </form>
    </main>
@endsection
