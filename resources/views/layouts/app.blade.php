<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Spark - Movie Ticket Reservation')</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-spark { background: linear-gradient(135deg, #FF6B6B 0%, #FF8E53 50%, #FFA500 100%); }
        .btn-primary { background: linear-gradient(135deg, #FF6B6B 0%, #FF8E53 100%); }
        .btn-primary:hover { background: linear-gradient(135deg, #FF5252 0%, #FF7A3D 100%); }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="gradient-spark shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-white text-2xl font-bold">🎬 Spark</a>
                </div>

                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-white hover:text-gray-200 px-3 py-2 rounded-md text-sm font-medium">Home</a>

                    <a href="{{ route('movies.index') }}" class="text-white hover:text-gray-200 px-3 py-2 rounded-md text-sm font-medium">Movies</a>

                    @auth
                        <a href="{{ route('bookings.index') }}" class="text-white hover:text-gray-200 px-3 py-2 rounded-md text-sm font-medium">My Bookings</a>

                        {{-- Show USER dashboard only (not admin) --}}
                        @if(auth()->check() && auth()->user()->role === 'user')
                            <a href="{{ route('dashboard') }}" class="text-white hover:text-gray-200 px-3 py-2 rounded-md text-sm font-medium">
                                Dashboard
                            </a>
                        @endif

                        {{-- Show ADMIN button only for admins --}}
                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="bg-white text-orange-600 hover:bg-gray-100 px-4 py-2 rounded-md text-sm font-medium">
                                Admin Panel
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="inline" id="logout-form">
                            @csrf
                            <button type="submit" class="text-white hover:text-gray-200 px-3 py-2 rounded-md text-sm font-medium">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-white hover:text-gray-200 px-3 py-2 rounded-md text-sm font-medium">Login</a>
                        <a href="{{ route('register') }}" class="bg-white text-orange-600 hover:bg-gray-100 px-4 py-2 rounded-md text-sm font-medium">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative max-w-7xl mx-auto mt-4" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative max-w-7xl mx-auto mt-4" role="alert">
            {{ session('error') ?? $errors->first() }}
        </div>
    @endif

    <!-- Main content -->
    <main class="flex-grow py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="gradient-spark text-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 text-center">
            <h3 class="text-lg font-semibold mb-1">🎬 Spark</h3>
            <p class="text-gray-200">Find the Spark. The easiest way to ignite your night out.</p>
            <p class="text-gray-300 mt-2 text-xs">&copy; {{ date('Y') }} Spark. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
