<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $vehicles = Vehicle::with('branch')
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->where('is_active', true)
            ->get();

        return response()->json([
            'success'  => true,
            'vehicles' => $vehicles,
        ]);
    }

    public function show(Vehicle $vehicle)
    {
        return response()->json([
            'success' => true,
            'vehicle' => $vehicle->load(['branch', 'driver']),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_id'    => 'required|exists:branches,id',
            'plate_number' => 'required|string|unique:vehicles',
            'name'         => 'required|string',
            'type'         => 'required|in:luxury_coach,standard_bus,minibus,saloon,suv',
            'capacity'     => 'required|integer|min:1',
        ]);

        $vehicle = Vehicle::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Vehicle created successfully',
            'vehicle' => $vehicle,
        ], 201);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'plate_number' => 'sometimes|string|unique:vehicles,plate_number,' . $vehicle->id,
            'type'         => 'sometimes|in:luxury_coach,standard_bus,minibus,saloon,suv',
            'status'       => 'sometimes|in:available,on_trip,maintenance,retired',
        ]);

        $vehicle->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Vehicle updated successfully',
            'vehicle' => $vehicle,
        ]);
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->update(['is_active' => false]);

        return response()->json([
            'success' => true,
            'message' => 'Vehicle deactivated successfully',
        ]);
    }
}