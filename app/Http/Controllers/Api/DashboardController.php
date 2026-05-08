<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Branch;
use App\Models\Charter;
use App\Models\Driver;
use App\Models\Payment;
use App\Models\Trip;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Super Admin Dashboard
    public function admin()
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'total_branches'    => Branch::count(),
                'total_vehicles'    => Vehicle::where('is_active', true)->count(),
                'total_drivers'     => Driver::count(),
                'total_passengers'  => User::where('role', 'passenger')->count(),
                'total_bookings'    => Booking::count(),
                'total_trips'       => Trip::count(),
                'total_revenue'     => Payment::where('status', 'successful')->sum('amount'),
                'pending_charters'  => Charter::where('status', 'pending')->count(),
                'active_trips'      => Trip::where('status', 'in_transit')->count(),
                'today_bookings'    => Booking::whereDate('created_at', today())->count(),
                'today_revenue'     => Payment::where('status', 'successful')
                    ->whereDate('paid_at', today())->sum('amount'),
                'monthly_bookings'  => Booking::whereMonth('created_at', now()->month)->count(),
                'monthly_revenue'   => Payment::where('status', 'successful')
                    ->whereMonth('paid_at', now()->month)->sum('amount'),
            ],
        ]);
    }

    // Branch Manager Dashboard
    public function branch(Request $request)
    {
        $branchId = $request->user()->branch_id;

        return response()->json([
            'success' => true,
            'data'    => [
                'total_vehicles'   => Vehicle::where('branch_id', $branchId)->where('is_active', true)->count(),
                'total_drivers'    => Driver::where('branch_id', $branchId)->count(),
                'total_bookings'   => Booking::where('branch_id', $branchId)->count(),
                'pending_charters' => Charter::where('branch_id', $branchId)->where('status', 'pending')->count(),
                'active_trips'     => Trip::where('branch_id', $branchId)->where('status', 'in_transit')->count(),
                'today_bookings'   => Booking::where('branch_id', $branchId)->whereDate('created_at', today())->count(),
                'today_revenue'    => Payment::whereHas('booking', fn($q) => $q->where('branch_id', $branchId))
                    ->where('status', 'successful')->whereDate('paid_at', today())->sum('amount'),
                'upcoming_trips'   => Trip::where('branch_id', $branchId)
                    ->where('status', 'scheduled')
                    ->where('departure_time', '>=', now())
                    ->with(['route', 'vehicle', 'driver.user'])
                    ->orderBy('departure_time')
                    ->take(5)
                    ->get(),
            ],
        ]);
    }
}