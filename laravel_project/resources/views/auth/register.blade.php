@extends('layout.app')

@section('title', 'Register')

@section('content')
<div class="max-w-md mx-auto p-6 bg-white rounded shadow-md border border-gray-200">
    <h2 class="text-2xl font-semibold mb-6 text-center text-orange">Register</h2>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ url('/register') }}">
        @csrf

        <div class="mb-4">
            <label for="name" class="block mb-1 font-medium text-gray-700">Name</label>
            <input type="text" name="name" id="name" required autofocus
                class="w-full p-2 border rounded border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange focus:border-orange" />
        </div>

        <div class="mb-4">
            <label for="email" class="block mb-1 font-medium text-gray-700">Email</label>
            <input type="email" name="email" id="email" required
                class="w-full p-2 border rounded border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange focus:border-orange" />
        </div>

        <div class="mb-4">
            <label for="password" class="block mb-1 font-medium text-gray-700">Password</label>
            <input type="password" name="password" id="password" required
                class="w-full p-2 border rounded border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange focus:border-orange" />
        </div>

        <div class="mb-6">
            <label for="password_confirmation" class="block mb-1 font-medium text-gray-700">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                class="w-full p-2 border rounded border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange focus:border-orange" />
        </div>

        <div class="mb-6">
            <label for="role" class="block mb-1 font-medium text-gray-700">Role</label>
            <select name="role" id="role" required
                class="w-full p-2 border rounded border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange focus:border-orange">
                <option value="volunteer" selected>Volunteer</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <button type="submit"
            class="w-full bg-orange text-white font-bold py-2 rounded hover:bg-orange-dark transition">Register</button>
    </form>
</div>
@endsection
