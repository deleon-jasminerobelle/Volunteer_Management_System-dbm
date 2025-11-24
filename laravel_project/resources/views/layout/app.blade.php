<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Volunteer Management')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-black font-sans">

    <header class="bg-orange p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
<a href="{{ url('/') }}" class="flex items-center space-x-2">
    <img src="{{ asset('assets/nlcom_logo.jpg') }}" alt="NLCom Logo" class="h-10 w-auto" />
    <span class="text-white font-bold text-xl">Volunteer Management</span>
</a>

            <nav>
                @auth
                    <a href="{{ route('volunteer.dashboard') }}" class="text-white px-3 py-2 hover:underline">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-white px-3 py-2 hover:underline">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-white px-3 py-2 hover:underline">Login</a>
                    <a href="{{ url('/register') }}" class="text-white px-3 py-2 hover:underline">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8 min-h-[80vh]">
        @yield('content')
    </main>

    <footer class="bg-black text-white p-4 text-center">
        &copy; {{ date('Y') }} Volunteer Management System
    </footer>

</body>
</html>
