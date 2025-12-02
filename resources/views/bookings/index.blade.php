@extends('layouts.app')

@section('title', 'My Bookings - Spark')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">🎫 My Bookings</h1>
    
    @forelse($bookings as $booking)
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $booking->movie->title }}</h3>
                <p class="text-gray-600 mb-1">{{ $booking->showtime->show_date->format('F d, Y h:i A') }}</p>
                <p class="text-gray-600 mb-1">{{ $booking->showtime->theater_name }}</p>
                <p class="text-gray-600 mb-2">Seats: <strong>{{ implode(', ', $booking->seat_numbers) }}</strong></p>
                <p class="text-sm text-gray-500">Reference: {{ $booking->booking_reference }}</p>
            </div>
            <div class="text-right">
                <span class="inline-block px-3 py-1 rounded-full text-sm font-medium
                    {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-800' : 
                       ($booking->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                    {{ ucfirst($booking->status) }}
                </span>
                <p class="text-orange-600 font-bold text-xl mt-2">${{ number_format($booking->total_price, 2) }}</p>
                <a href="{{ route('bookings.show', $booking->id) }}" class="text-orange-600 hover:text-orange-800 text-sm mt-2 inline-block">
                    View Details →
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <p class="text-gray-500 text-xl mb-4">You haven't made any bookings yet.</p>
        <a href="{{ route('movies.index') }}" class="btn-primary text-white px-6 py-3 rounded-lg font-semibold inline-block">
            Browse Movies
        </a>
    </div>
    @endforelse

    <div class="mt-8">
        {{ $bookings->links() }}
    </div>
</div>
@endsection

