@extends('layouts.app')

@section('title', 'Booking Details - Spark')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-4">
        <a href="{{ route('admin.bookings.index') }}" class="text-orange-600 hover:text-orange-800">← Back to Bookings</a>
    </div>

    <h1 class="text-4xl font-bold text-gray-800 mb-8">🎫 Booking Details</h1>

    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="space-y-6">
            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-4">Booking Information</h2>
                <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Reference:</span>
                        <span class="font-semibold">{{ $booking->booking_reference }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                            {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-800' : 
                               ($booking->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-4">Movie Details</h2>
                <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Movie:</span>
                        <span class="font-semibold">{{ $booking->movie->title }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Showtime:</span>
                        <span class="font-semibold">{{ $booking->showtime->show_date->format('F d, Y h:i A') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Theater:</span>
                        <span class="font-semibold">{{ $booking->showtime->theater_name }}</span>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-4">Booking Details</h2>
                <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">User:</span>
                        <span class="font-semibold">{{ $booking->user->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Email:</span>
                        <span class="font-semibold">{{ $booking->user->email }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Seats:</span>
                        <span class="font-semibold">{{ implode(', ', $booking->seat_numbers) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Quantity:</span>
                        <span class="font-semibold">{{ $booking->quantity }} ticket(s)</span>
                    </div>
                    <div class="flex justify-between border-t pt-3">
                        <span class="text-gray-600 text-lg">Total:</span>
                        <span class="font-bold text-orange-600 text-lg">${{ number_format($booking->total_price, 2) }}</span>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-4">Update Status</h2>
                <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="flex space-x-4">
                        <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                            <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <button type="submit" class="btn-primary text-white px-6 py-2 rounded-lg font-semibold">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

