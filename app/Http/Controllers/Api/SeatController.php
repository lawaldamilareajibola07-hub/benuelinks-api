<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Seat;
use App\Models\Trip;
use Illuminate\Http\Request;

class SeatController extends Controller
{
    // Get all seats for a trip
    public function index(Request $request)
    {
        $request->validate([
            'trip_id' => 'required|exists:trips,id',
        ]);

        $seats = Seat::where('trip_id', $request->trip_id)
            ->orderBy('seat_number')
            ->get();

        $trip = Trip::find($request->trip_id);

        return response()->json([
            'success'         => true,
            'seats'           => $seats,
            'total'           => $trip->total_seats,
            'available'       => $trip->available_seats,
            'booked'          => $trip->total_seats - $trip->available_seats,
        ]);
    }

    // Check if specific seats are available
    public function check(Request $request)
    {
        $request->validate([
            'trip_id'      => 'required|exists:trips,id',
            'seat_numbers' => 'required|array',
            'seat_numbers.*' => 'integer|min:1',
        ]);

        $unavailable = Seat::where('trip_id', $request->trip_id)
            ->whereIn('seat_number', $request->seat_numbers)
            ->where('status', '!=', 'available')
            ->pluck('seat_number');

        return response()->json([
            'success'     => true,
            'available'   => $unavailable->isEmpty(),
            'unavailable' => $unavailable,
        ]);
    }

    // Block a seat (admin/manager)
    public function block(Request $request)
    {
        $request->validate([
            'trip_id'     => 'required|exists:trips,id',
            'seat_number' => 'required|integer|min:1',
        ]);

        $seat = Seat::where('trip_id', $request->trip_id)
            ->where('seat_number', $request->seat_number)
            ->firstOrFail();

        if ($seat->status !== 'available') {
            return response()->json([
                'success' => false,
                'message' => 'Seat is not available to block',
            ], 400);
        }

        $seat->update(['status' => 'blocked']);

        // Decrement available seats
        Trip::find($request->trip_id)->decrement('available_seats');

        return response()->json([
            'success' => true,
            'message' => 'Seat blocked successfully',
        ]);
    }

    // Unblock a seat
    public function unblock(Request $request)
    {
        $request->validate([
            'trip_id'     => 'required|exists:trips,id',
            'seat_number' => 'required|integer|min:1',
        ]);

        $seat = Seat::where('trip_id', $request->trip_id)
            ->where('seat_number', $request->seat_number)
            ->firstOrFail();

        if ($seat->status !== 'blocked') {
            return response()->json([
                'success' => false,
                'message' => 'Seat is not blocked',
            ], 400);
        }

        $seat->update(['status' => 'available']);

        // Increment available seats
        Trip::find($request->trip_id)->increment('available_seats');

        return response()->json([
            'success' => true,
            'message' => 'Seat unblocked successfully',
        ]);
    }
}