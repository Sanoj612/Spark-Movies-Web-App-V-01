<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class DashboardController extends Controller
{
    /**
     * Show the user dashboard.
     */
    public function index()
    {
        // Get logged-in user
        $user = auth()->user();

        // Get user's bookings (with related showtime & movie)
        $bookings = Booking::with('showtime.movie')
            ->where('user_id', $user->id)
            ->get();

        // Return dashboard view with data
        return view('dashboard', compact('user', 'bookings'));
    }
}
