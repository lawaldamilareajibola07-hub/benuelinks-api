<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
    public function index(Request $request)
    {
        $drivers = Driver::with(['user', 'branch'])
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->get();

        return response()->json([
            'success' => true,
            'drivers' => $drivers,
        ]);
    }

    public function show(Driver $driver)
    {
        return response()->json([
            'success' => true,
            'driver'  => $driver->load(['user', 'branch', 'trips.route']),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|unique:users',
            'phone'           => 'required|string|unique:users',
            'password'        => 'required|string|min:4',
            'branch_id'       => 'required|exists:branches,id',
            'license_number'  => 'required|string|unique:drivers',
            'license_expiry'  => 'required|date|after:today',
            'nin'             => 'nullable|string',
            'guarantor_name'  => 'nullable|string',
            'guarantor_phone' => 'nullable|string',
        ]);

        // Create user account for driver
        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'password'  => Hash::make($request->password),
            'role'      => 'driver',
            'branch_id' => $request->branch_id,
            'is_active' => true,
        ]);

        // Create driver profile
        $driver = Driver::create([
            'user_id'         => $user->id,
            'branch_id'       => $request->branch_id,
            'license_number'  => $request->license_number,
            'license_expiry'  => $request->license_expiry,
            'nin'             => $request->nin,
            'guarantor_name'  => $request->guarantor_name,
            'guarantor_phone' => $request->guarantor_phone,
            'status'          => 'available',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Driver created successfully',
            'driver'  => $driver->load(['user', 'branch']),
        ], 201);
    }

    public function update(Request $request, Driver $driver)
    {
        $request->validate([
            'license_number'  => 'sometimes|string|unique:drivers,license_number,' . $driver->id,
            'license_expiry'  => 'sometimes|date',
            'status'          => 'sometimes|in:available,on_trip,on_leave,suspended',
            'guarantor_name'  => 'nullable|string',
            'guarantor_phone' => 'nullable|string',
        ]);

        $driver->update($request->only([
            'license_number',
            'license_expiry',
            'status',
            'nin',
            'guarantor_name',
            'guarantor_phone',
        ]));

        // Update user info if provided
        if ($request->has('name') || $request->has('phone')) {
            $driver->user->update($request->only(['name', 'phone']));
        }

        return response()->json([
            'success' => true,
            'message' => 'Driver updated successfully',
            'driver'  => $driver->load(['user', 'branch']),
        ]);
    }

    public function destroy(Driver $driver)
    {
        $driver->user->update(['is_active' => false]);
        $driver->update(['status' => 'suspended']);

        return response()->json([
            'success' => true,
            'message' => 'Driver deactivated successfully',
        ]);
    }

    // Get driver trips
    public function trips(Driver $driver)
    {
        return response()->json([
            'success' => true,
            'trips'   => $driver->trips()
                ->with(['route', 'vehicle', 'branch'])
                ->latest('departure_time')
                ->get(),
        ]);
    }

    // Driver dashboard
    public function dashboard(Request $request)
    {
        $driver = Driver::where('user_id', $request->user()->id)->firstOrFail();

        return response()->json([
            'success' => true,
            'data'    => [
                'total_trips'    => $driver->total_trips,
                'rating'         => $driver->rating,
                'status'         => $driver->status,
                'upcoming_trips' => $driver->trips()
                    ->with(['route', 'vehicle'])
                    ->where('status', 'scheduled')
                    ->where('departure_time', '>=', now())
                    ->orderBy('departure_time')
                    ->take(5)
                    ->get(),
                'recent_trips'   => $driver->trips()
                    ->with(['route', 'vehicle'])
                    ->where('status', 'completed')
                    ->latest()
                    ->take(5)
                    ->get(),
            ],
        ]);
    }
}