@extends('layouts.app')
@section('title', 'User Dashboard')

@section('content')
@php
    $totalBookings = $bookings->count();
    $upcoming = $bookings->filter(fn($b) =>
        $b->showtime && $b->showtime->show_date >= now()
    )->count();

    $moviesWatched = $bookings->unique('showtime.movie_id')->count();
@endphp

<!-- Main Container -->
<div class="max-w-7xl mx-auto px-4">

    <!-- Welcome Header -->
    <h1 class="text-3xl font-bold text-indigo-700 mb-6">
        Welcome, {{ $user->name }}!
    </h1>

    <!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div style="background: linear-gradient(to right, #4f46e5, #8b5cf6); color: white; padding: 1.5rem; border-radius: 1rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1.125rem; font-weight: 600;">Total Bookings</h3>
        <p style="font-size: 2.25rem; font-weight: 700; margin-top: 0.5rem;">{{ $totalBookings }}</p>
    </div>

    <div style="background: linear-gradient(to right, #ec4899, #ef4444); color: white; padding: 1.5rem; border-radius: 1rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1.125rem; font-weight: 600;">Upcoming Shows</h3>
        <p style="font-size: 2.25rem; font-weight: 700; margin-top: 0.5rem;">{{ $upcoming }}</p>
    </div>

    <div style="background: linear-gradient(to right, #10b981, #22c55e); color: white; padding: 1.5rem; border-radius: 1rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1.125rem; font-weight: 600;">Movies Watched</h3>
        <p style="font-size: 2.25rem; font-weight: 700; margin-top: 0.5rem;">{{ $moviesWatched }}</p>
    </div>

</div>

    <!-- Bookings Section -->
    <div class="bg-white shadow-lg rounded-xl p-6">

        <h2 class="text-2xl font-bold text-gray-800 mb-4">Your Bookings</h2>

        @if($bookings->count() == 0)
            <p class="text-gray-600 text-lg">You have no bookings yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-blue-500 text-white">
                            <th class="p-3 text-left">Movie</th>
                            <th class="p-3 text-left">Date</th>
                            <th class="p-3 text-left">Time</th>
                            <th class="p-3 text-left">Seats</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr class="border-b hover:bg-gray-100">
                                <td class="p-3">{{ optional($booking->showtime)->movie->title ?? 'N/A' }}</td>
                                <td class="p-3">{{ optional($booking->showtime)->show_date?->format('Y-m-d') ?? 'N/A' }}</td>
                                <td class="p-3">{{ optional($booking->showtime)->show_date?->format('H:i A') ?? 'N/A' }}</td>
                                <td class="p-3">{{ is_array($booking->seat_numbers) ? implode(', ', $booking->seat_numbers) : $booking->seat_numbers ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>

</div>
@endsection
