<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Showtime;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::where('is_active', true)
            ->orderBy('release_date', 'desc')
            ->paginate(12);

        return view('movies.index', compact('movies'));
    }

    public function show($id)
    {
        $movie = Movie::with('showtimes')->findOrFail($id);
        
        $showtimes = Showtime::where('movie_id', $id)
            ->where('show_date', '>=', now())
            ->orderBy('show_date', 'asc')
            ->get();

        return view('movies.show', compact('movie', 'showtimes'));
    }
}
