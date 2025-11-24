@extends('layout.app')

@section('title', 'Volunteer Dashboard')

@section('content')
    <div class="mb-8 flex justify-between items-center">
        <h1 class="text-4xl font-extrabold text-orange">Volunteer Dashboard</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="bg-orange hover:bg-orange-dark text-white font-bold px-5 py-2 rounded shadow transition focus:outline-none focus:ring-4 focus:ring-orange-light">
                Logout
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6 border border-gray-200">
            <h2 class="text-xl font-semibold mb-4">My Volunteer Info</h2>
            <p>View and update your volunteer profile and information.</p>
            <a href="{{ route('volunteer.form') }}"
               class="inline-block mt-4 bg-orange text-white px-4 py-2 rounded hover:bg-orange-dark transition">
               Update Info
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border border-gray-200">
            <h2 class="text-xl font-semibold mb-4">Opportunities</h2>
            <p>Browse upcoming volunteer opportunities and events.</p>
            <a href="#"
               class="inline-block mt-4 bg-orange text-white px-4 py-2 rounded hover:bg-orange-dark transition">
               View Opportunities
            </a>
        </div>
    </div>
@endsection
