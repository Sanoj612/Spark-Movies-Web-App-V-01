<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Movie;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_movies' => Movie::count(),
            'active_movies' => Movie::where('is_active', true)->count(),
            'total_bookings' => Booking::count(),
            'total_revenue' => Booking::where('status', 'confirmed')->sum('total_price'),
            'recent_bookings' => Booking::with(['user', 'movie', 'showtime'])
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
