@extends('layouts.app')

@section('title', 'Movies - Spark')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">🎬 All Movies</h1>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($movies as $movie)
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
                <p class="text-gray-600 text-sm mb-2">{{ $movie->genre }} • {{ $movie->duration }} min</p>
                <p class="text-orange-600 font-semibold text-lg mb-3">${{ number_format($movie->price, 2) }}</p>

                <a href="{{ route('movies.show', $movie->id) }}"
                style="display:block; padding:10px 20px; background:#ff6b35; color:white;
                       border-radius:50px; font-size:14px; text-align:center; 
                       text-decoration:none; transition:0.3s;"
                onmouseover="this.style.background='#ff8c61'"
                onmouseout="this.style.background='#ff6b35'">
                    View Details
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <p class="text-gray-500 text-xl">No movies available at the moment.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $movies->links() }}
    </div>
</div>
@endsection
