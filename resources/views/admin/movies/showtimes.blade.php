@extends('layouts.app')

@section('title', 'Manage Showtimes - Spark')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-800">📅 Showtimes for {{ $movie->title }}</h1>
            <a href="{{ route('admin.movies.index') }}" class="text-orange-600 hover:text-orange-800 mt-2 inline-block">← Back to Movies</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Add New Showtime</h2>
        <form action="{{ route('admin.movies.showtimes.store', $movie->id) }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Show Date & Time</label>
                    <input type="datetime-local" name="show_date" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Theater Name</label>
                    <input type="text" name="theater_name" value="{{ old('theater_name', 'Main Theater') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Seats</label>
                    <input type="number" name="total_seats" value="{{ old('total_seats', 50) }}" required min="1" max="200" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn-primary text-white px-6 py-2 rounded-lg font-semibold w-full">Add Showtime</button>
                </div>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Time</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Theater</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Seats</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Available</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($showtimes as $showtime)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $showtime->show_date->format('M d, Y h:i A') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $showtime->theater_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $showtime->total_seats }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold {{ $showtime->available_seats > 0 ? 'text-green-600' : 'text-red-600' }}">{{ $showtime->available_seats }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">No showtimes found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

