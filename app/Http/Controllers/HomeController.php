<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $upcomingMovies = Movie::where('is_active', true)
            ->where('release_date', '>=', now())
            ->orderBy('release_date', 'asc')
            ->take(6)
            ->get();

        $currentMovies = Movie::where('is_active', true)
            ->where('release_date', '<=', now())
            ->orderBy('release_date', 'desc')
            ->take(6)
            ->get();

        return view('home', compact('upcomingMovies', 'currentMovies'));
    }
}
