@extends('layouts.app')

@section('title', $movie->title . ' - Spark')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/3">
                <div class="h-96 bg-gradient-to-br from-orange-400 to-pink-500 flex items-center justify-center">
                    @if($movie->poster)
                        <img src="{{ asset('storage/' . $movie->poster) }}" alt="{{ $movie->title }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-white text-6xl">🎬</span>
                    @endif
                </div>
            </div>
            <div class="md:w-2/3 p-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-4">{{ $movie->title }}</h1>
                <div class="flex items-center space-x-4 mb-4">
                    <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm font-medium">{{ $movie->genre }}</span>
                    <span class="text-gray-600">{{ $movie->duration }} minutes</span>
                    <span class="text-orange-600 font-bold text-xl">${{ number_format($movie->price, 2) }}</span>
                </div>
                <p class="text-gray-700 mb-6">{{ $movie->description }}</p>
                <p class="text-gray-600 mb-6"><strong>Release Date:</strong> {{ $movie->release_date->format('F d, Y') }}</p>
            </div>
        </div>
    </div>

    @if($showtimes->count() > 0)
    <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">📅 Available Showtimes</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($showtimes as $showtime)
            <div class="border border-gray-200 rounded-lg p-4 hover:border-orange-500 transition">
                <p class="font-semibold text-lg mb-2">{{ $showtime->show_date->format('M d, Y') }}</p>
                <p class="text-gray-600 mb-2">{{ $showtime->show_date->format('h:i A') }}</p>
                <p class="text-sm text-gray-500 mb-2">{{ $showtime->theater_name }}</p>
                <p class="text-sm text-green-600 mb-4">{{ $showtime->available_seats }} seats available</p>
                @auth
                    <a href="{{ route('bookings.select-seats', $showtime->id) }}" class="btn-primary text-white px-4 py-2 rounded text-sm font-medium w-full text-center block">
                        Select Seats
                    </a>
                @else
                    <a href="{{ route('login') }}" 
                       style="
                             background: linear-gradient(to right, #2b21f1, #8b5cf6);
                             color: white;
                             padding: 0.5rem 1rem;
                             border-radius: 0.5rem;
                             font-size: 0.875rem;
                             font-weight: 500;
                             text-align: center;
                             display: block;
                             width: 100%;
                             text-decoration: none;
                             transition: background 0.3s;
                        "
                           onmouseover="this.style.background='linear-gradient(to right, #3730a3, #7c3aed)';" 
                           onmouseout="this.style.background='linear-gradient(to right, #4f46e5, #8b5cf6)';">
                            Login to Book
                    </a>

                @endauth
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="mt-8 bg-white rounded-lg shadow-lg p-6 text-center">
        <p class="text-gray-500 text-xl">No showtimes available for this movie.</p>
    </div>
    @endif
</div>
@endsection

