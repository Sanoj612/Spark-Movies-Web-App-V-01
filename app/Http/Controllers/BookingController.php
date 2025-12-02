<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Seat;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * Show all bookings for authenticated user
     */
    public function index()
    {
        $bookings = Booking::with(['movie', 'showtime'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Show the seat selection page
     */
    public function selectSeats($showtimeId)
    {
        $showtime = Showtime::with(['movie', 'seats'])->findOrFail($showtimeId);

        // Initialize seats if not already created
        if ($showtime->seats->isEmpty()) {
            $this->initializeSeats($showtime);
            $showtime->refresh()->load('seats');
        }

        return view('bookings.select-seats', compact('showtime'));
    }

    /**
     * Store a new booking
     */
    public function store(Request $request, $showtimeId)
    {
        // Decode JSON from hidden input instead of explode
        if (is_string($request->seat_numbers)) {
            $request->merge([
                'seat_numbers' => json_decode($request->seat_numbers, true)
            ]);
        }

        // Validate
        $request->validate([
            'seat_numbers' => 'required|array|min:1',
            'seat_numbers.*' => 'string',
        ]);

        $showtime = Showtime::with('movie')->findOrFail($showtimeId);
        $seatNumbers = $request->seat_numbers;
        $quantity = count($seatNumbers);

        DB::beginTransaction();
        try {

            // Check seat availability
            foreach ($seatNumbers as $seatNumber) {
                $seat = Seat::where('showtime_id', $showtimeId)
                    ->where('seat_number', $seatNumber)
                    ->first();

                if (!$seat || !$seat->is_available) {
                    return back()->withErrors([
                        'seat_numbers' => "Seat {$seatNumber} is not available."
                    ]);
                }
            }

            // Create booking
            $totalPrice = $showtime->movie->price * $quantity;
            $booking = Booking::create([
                'user_id' => Auth::id(),
                'showtime_id' => $showtimeId,
                'movie_id' => $showtime->movie_id,
                'seat_numbers' => $seatNumbers, // match model & migration
                'quantity' => $quantity,
                'total_price' => $totalPrice,
                'status' => 'confirmed',
            ]);

            // Update seat availability
            Seat::where('showtime_id', $showtimeId)
                ->whereIn('seat_number', $seatNumbers)
                ->update(['is_available' => false]);

            $showtime->decrement('available_seats', $quantity);

            DB::commit();

            return redirect()
                ->route('bookings.show', $booking->id)
                ->with('success', 'Booking confirmed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Booking failed. Please try again.']);
        }
    }

    /**
     * Show booking confirmation page
     */
    public function show($id)
    {
        $booking = Booking::with(['movie', 'showtime', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('bookings.show', compact('booking'));
    }

    /**
     * Initialize seats for a showtime
     */
    private function initializeSeats(Showtime $showtime)
    {
        $rows = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
        $seatsPerRow = ceil($showtime->total_seats / count($rows));

        foreach ($rows as $row) {
            for ($i = 1; $i <= $seatsPerRow; $i++) {
                Seat::create([
                    'showtime_id' => $showtime->id,
                    'seat_number' => $row . $i,
                    'is_available' => true,
                ]);
            }
        }
    }
}
