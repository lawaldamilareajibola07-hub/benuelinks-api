<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    // Get all branches (public)
    public function index(Request $request)
    {
        $branches = Branch::with(['manager', 'vehicles', 'drivers'])
            ->when($request->state, fn($q) => $q->where('state', $request->state))
            ->when($request->search, fn($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->where('is_active', true)
            ->get();

        return response()->json([
            'success'  => true,
            'branches' => $branches,
        ]);
    }

    // Get single branch
    public function show(Branch $branch)
    {
        return response()->json([
            'success' => true,
            'branch'  => $branch->load(['manager', 'vehicles', 'drivers', 'routes']),
        ]);
    }

    // Create branch (admin only)
    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'state'        => 'required|string',
            'city'         => 'required|string',
            'address'      => 'required|string',
            'phone'        => 'required|string',
            'email'        => 'nullable|email',
            'opening_time' => 'nullable|string',
            'closing_time' => 'nullable|string',
        ]);

        $branch = Branch::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Branch created successfully',
            'branch'  => $branch,
        ], 201);
    }

    // Update branch
    public function update(Request $request, Branch $branch)
    {
        $request->validate([
            'name'    => 'sometimes|string|max:255',
            'state'   => 'sometimes|string',
            'city'    => 'sometimes|string',
            'address' => 'sometimes|string',
            'phone'   => 'sometimes|string',
            'email'   => 'nullable|email',
        ]);

        $branch->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Branch updated successfully',
            'branch'  => $branch,
        ]);
    }

    // Delete branch
    public function destroy(Branch $branch)
    {
        $branch->delete();

        return response()->json([
            'success' => true,
            'message' => 'Branch deleted successfully',
        ]);
    }

    // Get branch vehicles
    public function vehicles(Branch $branch)
    {
        return response()->json([
            'success'  => true,
            'vehicles' => $branch->vehicles()->where('is_active', true)->get(),
        ]);
    }

    // Get branch trips
    public function trips(Branch $branch)
    {
        return response()->json([
            'success' => true,
            'trips'   => $branch->trips()
                ->with(['route', 'vehicle', 'driver'])
                ->where('status', 'scheduled')
                ->where('departure_time', '>=', now())
                ->orderBy('departure_time')
                ->get(),
        ]);
    }
}