@extends('layouts.app')

@section('title', 'Booking Confirmation - Spark')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-lg p-8 text-center">
        <div class="mb-6">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-4xl">✓</span>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Booking Confirmed!</h1>
            <p class="text-gray-600">Your booking reference: <strong class="text-orange-600">{{ $booking->booking_reference }}</strong></p>
        </div>

        <div class="bg-gray-50 rounded-lg p-6 mb-6 text-left">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Booking Details</h2>
            <div class="space-y-3">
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
                <div class="flex justify-between">
                    <span class="text-gray-600">Seats:</span>
                    <span class="font-semibold">{{ implode(', ', $booking->seat_numbers) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Quantity:</span>
                    <span class="font-semibold">{{ $booking->quantity }} ticket(s)</span>
                </div>
                <div class="flex justify-between border-t pt-3 mt-3">
                    <span class="text-gray-600 text-lg">Total:</span>
                    <span class="font-bold text-orange-600 text-lg">${{ number_format($booking->total_price, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="flex space-x-4">
            <a href="{{ route('bookings.index') }}" class="btn-primary text-white px-6 py-3 rounded-lg font-semibold">
                View All Bookings
            </a>
            <a href="{{ route('home') }}" class="btn-secondary text-white px-6 py-3 rounded-lg font-semibold">
                Back to Home
            </a>
        </div>
    </div>
</div>
@endsection

