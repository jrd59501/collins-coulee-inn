@extends('layouts.site', ['title' => 'Account'])

@section('content')
    <main id="content" class="max-w-xl px-6 py-12 mx-auto">
        <h1 class="text-4xl font-semibold font-display">Account</h1>

        {{-- Fortify sends back a short code after saving. Turn it into words --}}
        @if (session('status') == 'profile-information-updated')
            <p role="status" class="mt-4 text-sm text-sage">Name and email saved.</p>
        @elseif (session('status') == 'password-updated')
            <p role="status" class="mt-4 text-sm text-sage">Password changed.</p>
        @endif

        <form method="POST" action="{{ route('user-profile-information.update') }}" class="p-6 mt-8 space-y-4 bg-white border rounded border-line">
            @csrf
            @method('PUT')
            <h2 class="text-xl font-semibold font-display">Name and email</h2>
            <label class="block text-sm">Name
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
            </label>
            <label class="block text-sm">Email
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
            </label>

            {{-- Each form has its own error bag so errors show under the right form --}}
            @foreach ($errors->updateProfileInformation->all() as $error)
                <p class="text-sm text-barn">{{ $error }}</p>
            @endforeach

            <button class="px-5 py-2 font-medium text-white rounded bg-barn hover:bg-barn-dark">Save</button>
        </form>

        <form method="POST" action="{{ route('user-password.update') }}" class="p-6 mt-6 space-y-4 bg-white border rounded border-line">
            @csrf
            @method('PUT')
            <h2 class="text-xl font-semibold font-display">Password</h2>
            <label class="block text-sm">Current password
                <input type="password" name="current_password" required autocomplete="current-password" class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
            </label>
            <label class="block text-sm">New password
                <input type="password" name="password" required autocomplete="new-password" class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
            </label>
            <label class="block text-sm">New password again
                <input type="password" name="password_confirmation" required autocomplete="new-password" class="block w-full px-3 py-2 mt-1 bg-white border rounded border-line">
            </label>

            @foreach ($errors->updatePassword->all() as $error)
                <p class="text-sm text-barn">{{ $error }}</p>
            @endforeach

            <button class="px-5 py-2 font-medium text-white rounded bg-barn hover:bg-barn-dark">Change password</button>
        </form>
    </main>
@endsection
