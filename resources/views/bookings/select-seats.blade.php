@extends('layouts.app')

@section('title', 'Select Seats - Spark')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ $showtime->movie->title }}</h2>
        <p class="text-gray-600">{{ $showtime->show_date->format('F d, Y h:i A') }} • {{ $showtime->theater_name }}</p>
        <p class="text-orange-600 font-semibold mt-2">${{ number_format($showtime->movie->price, 2) }} per ticket</p>
    </div>

    <form action="{{ route('bookings.store', $showtime->id) }}" method="POST" id="bookingForm">
        @csrf
        <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Select Your Seats</h3>

            <div class="mb-6">
                <div class="flex justify-center mb-4">
                    <div class="bg-blue-500 text-white px-4 py-2 rounded">SCREEN</div>
                </div>

                <div class="space-y-4 max-w-xl mx-auto">
                    @php
                        $rows = ['A','B','C','D','E','F','G','H'];
                        $seatsPerRow = 10;  
                    @endphp

                    @foreach($rows as $row)
                        <div class="flex justify-center space-x-3">
                            @for($i = 1; $i <= $seatsPerRow; $i++)
                                @php
                                    $seatNumber = $row . $i;
                                    $seat = $showtime->seats->firstWhere('seat_number', $seatNumber);
                                    $isAvailable = $seat ? $seat->is_available : true;

                                    // group spacing:
                                    $extraSpace = ($i == 6 || $i == 8) ? 'ml-6' : '';
                                @endphp

                                <button
                                    type="button"
                                    data-seat="{{ $seatNumber }}"
                                    class="seat-btn p-2 rounded text-xs font-medium transition {{ $extraSpace }}
                                        {{ $isAvailable ? 'bg-green-200 hover:bg-green-300 text-green-800' : 'bg-red-200 text-red-600 cursor-not-allowed' }}"
                                    {{ !$isAvailable ? 'disabled' : '' }}
                                >
                                    {{ $seatNumber }}
                                </button>
                            @endfor
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-center space-x-6 mb-6">
                <div class="flex items-center space-x-2">
                    <div class="w-6 h-6 bg-green-200 rounded"></div>
                    <span class="text-sm">Available</span>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-6 h-6 bg-red-200 rounded"></div>
                    <span class="text-sm">Taken</span>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-6 h-6 bg-blue-500 rounded"></div>
                    <span class="text-sm">Selected</span>
                </div>
            </div>

            <input type="hidden" name="seat_numbers" id="selectedSeats" value="[]">

            <div id="selectedSeatsDisplay" class="mb-4 text-center">
                <p class="text-gray-600">No seats selected</p>
            </div>

            <div id="totalPrice" class="text-center mb-4">
                <p class="text-2xl font-bold text-orange-600">Total: $0.00</p>
            </div>

            <button type="submit" class="btn-primary text-white px-8 py-3 rounded-lg text-lg font-semibold w-full">
                Confirm Booking
            </button>
        </div>
    </form>
</div>

<script>
    let selectedSeats = [];
    const pricePerTicket = {{ $showtime->movie->price }};

    document.querySelectorAll('.seat-btn').forEach(btn => {
        if (!btn.disabled) {
            btn.addEventListener('click', function() {
                const seatNumber = this.dataset.seat;
                const index = selectedSeats.indexOf(seatNumber);

                if (index > -1) {
                    selectedSeats.splice(index, 1);
                    this.classList.remove('bg-orange-400', 'text-white');
                    this.classList.add('bg-green-200', 'text-green-800');
                } else {
                    selectedSeats.push(seatNumber);
                    this.classList.remove('bg-green-200', 'text-green-800');
                    this.classList.add('bg-orange-400', 'text-white');
                }

                updateDisplay();
            });
        }
    });

    function updateDisplay() {
        document.getElementById('selectedSeats').value = JSON.stringify(selectedSeats);

        if (selectedSeats.length > 0) {
            document.getElementById('selectedSeatsDisplay').innerHTML =
                `<p class="text-gray-800 font-semibold">Selected Seats: ${selectedSeats.join(', ')}</p>`;
            document.getElementById('totalPrice').innerHTML =
                `<p class="text-2xl font-bold text-orange-600">Total: $${(selectedSeats.length * pricePerTicket).toFixed(2)}</p>`;
        } else {
            document.getElementById('selectedSeatsDisplay').innerHTML =
                `<p class="text-gray-600">No seats selected</p>`;
            document.getElementById('totalPrice').innerHTML =
                `<p class="text-2xl font-bold text-orange-600">Total: $0.00</p>`;
        }
    }

    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        if (selectedSeats.length === 0) {
            e.preventDefault();
            alert('Please select at least one seat.');
            return false;
        }
    });
</script>
@endsection
