<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    // Get all routes (public)
    public function index(Request $request)
    {
        $routes = Route::with(['originBranch', 'destinationBranch'])
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->origin, fn($q) => $q->where('origin', 'like', '%' . $request->origin . '%'))
            ->when($request->destination, fn($q) => $q->where('destination', 'like', '%' . $request->destination . '%'))
            ->when($request->origin_branch_id, fn($q) => $q->where('origin_branch_id', $request->origin_branch_id))
            ->where('is_active', true)
            ->get();

        return response()->json([
            'success' => true,
            'routes'  => $routes,
        ]);
    }

    // Get single route
    public function show(Route $route)
    {
        return response()->json([
            'success' => true,
            'route'   => $route->load(['originBranch', 'destinationBranch', 'trips']),
        ]);
    }

    // Create route (admin only)
    public function store(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'origin'                => 'required|string',
            'destination'           => 'required|string',
            'origin_branch_id'      => 'required|exists:branches,id',
            'destination_branch_id' => 'nullable|exists:branches,id',
            'type'                  => 'required|in:inter_state,intra_state,city',
            'base_fare'             => 'required|numeric|min:0',
            'estimated_duration'    => 'required|integer|min:1',
            'distance_km'           => 'nullable|numeric|min:0',
        ]);

        $route = Route::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Route created successfully',
            'route'   => $route->load(['originBranch', 'destinationBranch']),
        ], 201);
    }

    // Update route
    public function update(Request $request, Route $route)
    {
        $request->validate([
            'name'               => 'sometimes|string|max:255',
            'type'               => 'sometimes|in:inter_state,intra_state,city',
            'base_fare'          => 'sometimes|numeric|min:0',
            'estimated_duration' => 'sometimes|integer|min:1',
            'distance_km'        => 'nullable|numeric|min:0',
            'is_active'          => 'sometimes|boolean',
        ]);

        $route->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Route updated successfully',
            'route'   => $route->load(['originBranch', 'destinationBranch']),
        ]);
    }

    // Delete route
    public function destroy(Route $route)
    {
        $route->update(['is_active' => false]);

        return response()->json([
            'success' => true,
            'message' => 'Route deactivated successfully',
        ]);
    }

    // Search trips by origin and destination
    public function search(Request $request)
    {
        $request->validate([
            'origin'      => 'required|string',
            'destination' => 'required|string',
            'date'        => 'required|date|after_or_equal:today',
            'seats'       => 'sometimes|integer|min:1',
        ]);

        $routes = Route::with(['originBranch', 'destinationBranch'])
            ->where('origin', 'like', '%' . $request->origin . '%')
            ->where('destination', 'like', '%' . $request->destination . '%')
            ->where('is_active', true)
            ->get();

        $results = [];

        foreach ($routes as $route) {
            $trips = $route->trips()
                ->with(['vehicle', 'driver.user', 'branch'])
                ->whereDate('departure_time', $request->date)
                ->where('status', 'scheduled')
                ->where('available_seats', '>=', $request->seats ?? 1)
                ->get();

            if ($trips->count() > 0) {
                $results[] = [
                    'route' => $route,
                    'trips' => $trips,
                ];
            }
        }

        return response()->json([
            'success' => true,
            'results' => $results,
            'total'   => count($results),
        ]);
    }
}