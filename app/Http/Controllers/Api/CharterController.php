<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Charter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CharterController extends Controller
{
    public function index(Request $request)
    {
        $charters = Charter::with(['branch', 'vehicle', 'driver'])
            ->when($request->user()->role === 'branch_manager',
                fn($q) => $q->where('branch_id', $request->user()->branch_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->get();

        return response()->json([
            'success'  => true,
            'charters' => $charters,
        ]);
    }

    public function show(Charter $charter)
    {
        return response()->json([
            'success' => true,
            'charter' => $charter->load(['branch', 'vehicle', 'driver.user', 'payment']),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_id'       => 'required|exists:branches,id',
            'client_name'     => 'required|string',
            'client_phone'    => 'required|string',
            'client_email'    => 'nullable|email',
            'organization'    => 'nullable|string',
            'pickup_location' => 'required|string',
            'destination'     => 'required|string',
            'departure_date'  => 'required|date|after:now',
            'duration_hours'  => 'required|integer|min:1',
            'passenger_count' => 'required|integer|min:1',
            'vehicle_type'    => 'required|in:luxury_coach,standard_bus,minibus,saloon,suv',
            'purpose'         => 'nullable|string',
            'lpo_required'    => 'boolean',
            'lpo_number'      => 'nullable|string',
        ]);

        $charter = Charter::create([
            ...$request->all(),
            'charter_reference' => 'CHT-' . strtoupper(Str::random(8)),
            'user_id'           => $request->user()?->id,
            'status'            => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Charter request submitted successfully',
            'charter' => $charter,
        ], 201);
    }

    // Approve charter (branch manager)
    public function approve(Request $request, Charter $charter)
    {
        $request->validate([
            'vehicle_id'     => 'required|exists:vehicles,id',
            'driver_id'      => 'required|exists:drivers,id',
            'quoted_amount'  => 'required|numeric|min:0',
            'deposit_amount' => 'required|numeric|min:0',
        ]);

        $charter->update([
            'status'         => 'approved',
            'vehicle_id'     => $request->vehicle_id,
            'driver_id'      => $request->driver_id,
            'quoted_amount'  => $request->quoted_amount,
            'deposit_amount' => $request->deposit_amount,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Charter approved successfully',
            'charter' => $charter->load(['vehicle', 'driver.user']),
        ]);
    }

    // Reject charter (branch manager)
    public function reject(Request $request, Charter $charter)
    {
        $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $charter->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Charter rejected',
        ]);
    }
}