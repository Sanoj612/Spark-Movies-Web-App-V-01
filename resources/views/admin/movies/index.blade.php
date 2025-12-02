@extends('layouts.app')

@section('title', 'Manage Movies - Spark')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- Add New Movie Button --}}
    <div class="flex justify-between items-center mb-8">
        <a href="{{ route('admin.movies.create') }}"
           style="
               background: linear-gradient(to right, #3b82f6, #1e40af);
               color: white;
               padding: 10px 20px;
               border-radius: 8px;
               font-weight: 600;
               display: inline-block;
               transition: 0.3s;
           "
           onmouseover="this.style.background='linear-gradient(to right, #1e40af, #1d4ed8)'"
           onmouseout="this.style.background='linear-gradient(to right, #3b82f6, #1e40af)'">
           + Add New Movie
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Poster</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Genre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($movies as $movie)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($movie->poster)
                            <img src="{{ asset('storage/' . $movie->poster) }}" alt="{{ $movie->title }}" class="w-16 h-24 object-cover rounded">
                        @else
                            <div class="w-16 h-24 bg-gradient-to-br from-orange-400 to-pink-500 text-white text-2xl rounded flex items-center justify-center">🎬</div>
                        @endif
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $movie->title }}</div>
                        <div class="text-sm text-gray-500">{{ $movie->duration }} min</div>
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $movie->genre }}</td>

                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-orange-600">
                        ${{ number_format($movie->price, 2) }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $movie->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $movie->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                    {{-- Action Buttons --}}
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex space-x-1">

                        {{-- Showtimes --}}
                        <a href="{{ route('admin.movies.showtimes', $movie->id) }}"
                           class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs font-semibold">
                           Showtimes
                        </a>

                        {{-- Edit --}}
                        <a href="{{ route('admin.movies.edit', $movie->id) }}"
                           class="inline-flex items-center bg-yellow-400 hover:bg-yellow-500 text-black px-2 py-1 rounded text-xs font-semibold">
                           Edit
                        </a>

                        {{-- Delete --}}
                        <form action="{{ route('admin.movies.destroy', $movie->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('Are you sure?')"
                              class="inline-flex">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs font-semibold">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        No movies found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $movies->links() }}
    </div>

</div>
@endsection
