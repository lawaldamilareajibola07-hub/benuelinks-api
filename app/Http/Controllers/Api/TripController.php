<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TripController extends Controller
{
    public function index(Request $request)
    {
        $trips = Trip::with(['route', 'vehicle', 'driver', 'branch'])
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->route_id, fn($q) => $q->where('route_id', $request->route_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->date, fn($q) => $q->whereDate('departure_time', $request->date))
            ->orderBy('departure_time')
            ->get();

        return response()->json([
            'success' => true,
            'trips'   => $trips,
        ]);
    }

    public function show(Trip $trip)
    {
        return response()->json([
            'success' => true,
            'trip'    => $trip->load(['route', 'vehicle', 'driver', 'branch', 'seats', 'bookings']),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'route_id'       => 'required|exists:routes,id',
            'vehicle_id'     => 'required|exists:vehicles,id',
            'driver_id'      => 'required|exists:drivers,id',
            'branch_id'      => 'required|exists:branches,id',
            'departure_time' => 'required|date|after:now',
            'fare'           => 'required|numeric|min:0',
            'total_seats'    => 'required|integer|min:1',
        ]);

        $trip = Trip::create([
            ...$request->all(),
            'trip_code'       => 'BNL-' . strtoupper(Str::random(8)),
            'available_seats' => $request->total_seats,
        ]);

        // Auto-generate seats
        for ($i = 1; $i <= $request->total_seats; $i++) {
            Seat::create([
                'trip_id'     => $trip->id,
                'seat_number' => $i,
                'status'      => 'available',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Trip created successfully',
            'trip'    => $trip->load(['route', 'vehicle', 'driver']),
        ], 201);
    }

    public function update(Request $request, Trip $trip)
    {
        $request->validate([
            'status'         => 'sometimes|in:scheduled,boarding,in_transit,completed,cancelled',
            'departure_time' => 'sometimes|date',
            'fare'           => 'sometimes|numeric|min:0',
        ]);

        $trip->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Trip updated successfully',
            'trip'    => $trip,
        ]);
    }

    // Get available seats for a trip
    public function seats(Trip $trip)
    {
        return response()->json([
            'success' => true,
            'seats'   => $trip->seats()->orderBy('seat_number')->get(),
        ]);
    }
}