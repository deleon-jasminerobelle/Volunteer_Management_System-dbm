@extends('layout.app')

@section('title', 'Reset Password')

@section('content')
<div class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-lg border border-gray-200">
    <h2 class="text-3xl font-extrabold mb-8 text-center text-orange">Reset Password</h2>

    @if ($errors->any())
    <div class="mb-6 p-4 bg-red-100 text-red-800 rounded shadow-sm" role="alert" aria-live="assertive">
        <ul class="list-disc pl-6 space-y-1">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" aria-label="Password Reset Form" novalidate>
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-6">
            <label for="email" class="block mb-2 font-semibold text-gray-800">Email Address</label>
            <input type="email" name="email" id="email" value="{{ $email ?? old('email') }}" required autofocus
                class="w-full p-3 border border-gray-300 rounded-lg shadow-sm transition focus:outline-none focus:ring-4 focus:ring-orange-light focus:border-orange"
                aria-required="true" />
        </div>

        <div class="mb-6">
            <label for="password" class="block mb-2 font-semibold text-gray-800">New Password</label>
            <input type="password" name="password" id="password" required
                class="w-full p-3 border border-gray-300 rounded-lg shadow-sm transition focus:outline-none focus:ring-4 focus:ring-orange-light focus:border-orange"
                aria-required="true" />
        </div>

        <div class="mb-8">
            <label for="password_confirmation" class="block mb-2 font-semibold text-gray-800">Confirm New Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                class="w-full p-3 border border-gray-300 rounded-lg shadow-sm transition focus:outline-none focus:ring-4 focus:ring-orange-light focus:border-orange"
                aria-required="true" />
        </div>

        <button type="submit"
            class="w-full bg-orange hover:bg-orange-dark text-white font-extrabold py-3 rounded-lg shadow-md transition focus:outline-none focus:ring-4 focus:ring-orange-light">
            Reset Password
        </button>
    </form>
</div>
@endsection
