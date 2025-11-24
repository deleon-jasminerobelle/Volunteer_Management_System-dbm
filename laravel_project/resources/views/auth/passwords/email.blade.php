@extends('layout.app')

@section('title', 'Reset Password')

@section('content')
<div class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-lg border border-gray-200">
    <h2 class="text-3xl font-extrabold mb-8 text-center text-orange">Reset Password</h2>
    
    @if (session('status'))
    <div class="mb-6 p-4 bg-green-100 text-green-800 rounded shadow-sm text-center">
        {{ session('status') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="mb-6 p-4 bg-red-100 text-red-800 rounded shadow-sm" role="alert" aria-live="assertive">
        <ul class="list-disc pl-6 space-y-1">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" aria-label="Reset Password Form" novalidate>
        @csrf

        <div class="mb-6">
            <label for="email" class="block mb-2 font-semibold text-gray-800">Email Address</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                class="w-full p-3 border border-gray-300 rounded-lg shadow-sm transition focus:outline-none focus:ring-4 focus:ring-orange-light focus:border-orange" aria-required="true" />
        </div>

        <button type="submit"
            class="w-full bg-orange hover:bg-orange-dark text-white font-extrabold py-3 rounded-lg shadow-md transition focus:outline-none focus:ring-4 focus:ring-orange-light">
            Send Password Reset Link
        </button>
    </form>
</div>
@endsection
