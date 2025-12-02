@extends('layouts.app')

@section('title', 'Spark - Find the Spark. The easiest way to ignite your night out.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Hero Section -->
    <div class="gradient-spark rounded-2xl p-12 text-white text-center mb-12 shadow-xl">
        <h1 class="text-5xl font-bold mb-4">Welcome To 🎬 Spark</h1>
        <p class="text-2xl mb-6">Ignite Your Night : Browse Current Showtimes</p>

        <a href="{{ route('movies.index') }}" 
           style="
             background-color: #3b82f6; /* blue */
             color: white; /* text color */
             padding: 0.75rem 2rem; /* px-8 py-3 */
             border-radius: 0.5rem; /* rounded-lg */
             font-size: 1.125rem; /* text-lg */
             font-weight: 600; /* font-semibold */
             text-decoration: none;
             display: inline-block;
             transition: background-color 0.3s;
         "
            onmouseover="this.style.backgroundColor='#2563eb';" 
           onmouseout="this.style.backgroundColor='#3b82f6';">
            Browse Movies
        </a>

    </div>

    <!-- Coming Soon -->
    @if($upcomingMovies->count() > 0)
    <section class="mb-12">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">🎭 Now Showing..!</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($upcomingMovies as $movie)
            <div class="bg-white rounded-lg shadow-md overflow-hidden transition"
                 style="transition: transform 0.3s ease, box-shadow 0.3s ease;"
                 onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)'"
                 onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)'">

                <div class="h-64 bg-gradient-to-br from-orange-400 to-pink-500 flex items-center justify-center">
                    @if($movie->poster)
                        <img src="{{ asset('storage/' . $movie->poster) }}" 
                             alt="{{ $movie->title }}" 
                             class="w-full h-full object-cover">
                    @else
                        <span class="text-white text-4xl">🎬</span>
                    @endif
                </div>

                <div class="p-4">
                    <h3 class="font-bold text-lg mb-2">{{ $movie->title }}</h3>
                    <p class="text-gray-600 text-sm mb-2">{{ $movie->genre }}</p>
                    <p class="text-orange-600 font-semibold">${{ number_format($movie->price, 2) }}</p>
                    <p class="text-gray-500 text-xs mt-2">Release: {{ $movie->release_date->format('M d, Y') }}</p>

                    <!-- Rounded Button -->
                    <a href="{{ route('movies.show', $movie->id) }}"
                    style="display:inline-block; padding:10px 20px; background:#ff6b35; color:white; 
                           border-radius:50px; font-size:14px; text-decoration:none; transition:0.3s;"
                    onmouseover="this.style.background='#ff8c61'"
                    onmouseout="this.style.background='#ff6b35'">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif


    <!-- Now Showing -->
    @if($currentMovies->count() > 0)
    <section>
        <h2 class="text-3xl font-bold text-gray-800 mb-6">🔥 Coming Soon..!</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($currentMovies as $movie)
            <div class="bg-white rounded-lg shadow-md overflow-hidden transition"
                 style="transition: transform 0.3s ease, box-shadow 0.3s ease;"
                 onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)'"
                 onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)'">

                <div class="h-64 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                    @if($movie->poster)
                        <img src="{{ asset('storage/' . $movie->poster) }}" 
                             alt="{{ $movie->title }}" 
                             class="w-full h-full object-cover">
                    @else
                        <span class="text-white text-4xl">🎬</span>
                    @endif
                </div>

                <div class="p-4">
                    <h3 class="font-bold text-lg mb-2">{{ $movie->title }}</h3>
                    <p class="text-gray-600 text-sm mb-2">{{ $movie->genre }}</p>
                    <p class="text-orange-600 font-semibold">${{ number_format($movie->price, 2) }}</p>

                    <!-- Rounded Button -->
                    <a href="{{ route('movies.show', $movie->id) }}"
                    style="display:inline-block; padding:10px 20px; background:#2563eb; color:white; 
                           border-radius:50px; font-size:14px; text-decoration:none; transition:0.3s;"
                    onmouseover="this.style.background='#3b82f6'"
                    onmouseout="this.style.background='#2563eb'">
                        Book Now
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
