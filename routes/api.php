<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BranchController;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\RouteController;
use App\Http\Controllers\Api\TripController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\CharterController;
use App\Http\Controllers\Api\SeatController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\AnnouncementController;
use App\Http\Controllers\Api\DashboardController;
use Illuminate\Support\Facades\Route;

// ── PUBLIC ROUTES ──────────────────────────────
Route::prefix('v1')->group(function () {

    // Auth
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login',    [AuthController::class, 'login']);

    // Public - Branches
    Route::get('branches',                  [BranchController::class, 'index']);
    Route::get('branches/{branch}',         [BranchController::class, 'show']);
    Route::get('branches/{branch}/vehicles',[BranchController::class, 'vehicles']);
    Route::get('branches/{branch}/trips',   [BranchController::class, 'trips']);

    // Public - Trips
    Route::get('trips',          [TripController::class, 'index']);
    Route::get('trips/{trip}',   [TripController::class, 'show']);
    Route::get('trips/{trip}/seats', [TripController::class, 'seats']);

    // Public - Booking lookup
    Route::get('bookings/find',  [BookingController::class, 'findByReference']);

    // Public - Announcements
    Route::get('announcements',  [AnnouncementController::class, 'index']);
// Public - Routes
Route::get('routes',              [RouteController::class, 'index']);
Route::get('routes/{route}',      [RouteController::class, 'show']);
Route::post('routes/search',      [RouteController::class, 'search']);

// Public - Vehicles
Route::get('vehicles',            [VehicleController::class, 'index']);
Route::get('vehicles/{vehicle}',  [VehicleController::class, 'show']);

// Paystack webhook (no auth needed)
Route::post('payments/webhook',   [PaymentController::class, 'webhook']);

// ── PROTECTED ROUTES ───────────────────────────
    Route::middleware('auth:sanctum')->group(function () {

        // Auth
        Route::get('auth/me',                [AuthController::class, 'me']);
        Route::post('auth/logout',           [AuthController::class, 'logout']);
        Route::put('auth/profile',           [AuthController::class, 'updateProfile']);
        Route::put('auth/change-password',   [AuthController::class, 'changePassword']);

        // Bookings
        Route::get('bookings',               [BookingController::class, 'index']);
        Route::post('bookings',              [BookingController::class, 'store']);
        Route::get('bookings/{booking}',     [BookingController::class, 'show']);
        Route::patch('bookings/{booking}/cancel', [BookingController::class, 'cancel']);

        // Charters
        Route::get('charters',               [CharterController::class, 'index']);
        Route::post('charters',              [CharterController::class, 'store']);
        Route::get('charters/{charter}',     [CharterController::class, 'show']);

        // Reviews
        Route::post('reviews',               [ReviewController::class, 'store']);
        Route::get('reviews',                [ReviewController::class, 'index']);

        // ── BRANCH MANAGER & ADMIN ──────────────
        Route::middleware('role:branch_manager|super_admin')->group(function () {

            // Dashboard
            Route::get('dashboard/branch',   [DashboardController::class, 'branch']);

            // Trips management
            Route::post('trips',             [TripController::class, 'store']);
            Route::put('trips/{trip}',       [TripController::class, 'update']);

            // Charter approval
            Route::put('charters/{charter}/approve', [CharterController::class, 'approve']);
            Route::put('charters/{charter}/reject',  [CharterController::class, 'reject']);
// Payments
Route::post('payments/booking',          [PaymentController::class, 'initializeBooking']);
Route::post('payments/charter',          [PaymentController::class, 'initializeCharter']);
Route::get('payments/verify',            [PaymentController::class, 'verify']);
Route::post('payments/refund',           [PaymentController::class, 'refund']);
Route::get('payments/history',           [PaymentController::class, 'history']);

// Seats
Route::get('seats',                      [SeatController::class, 'index']);
Route::post('seats/check',               [SeatController::class, 'check']);

// Driver dashboard
Route::get('driver/dashboard',           [DriverController::class, 'dashboard']);
Route::get('driver/trips',               [DriverController::class, 'trips']);
            // Vehicles
            Route::post('vehicles',          [VehicleController::class, 'store']);
            Route::put('vehicles/{vehicle}', [VehicleController::class, 'update']);
            Route::delete('vehicles/{vehicle}', [VehicleController::class, 'destroy']);

            // Announcements
            Route::post('announcements',     [AnnouncementController::class, 'store']);
            Route::put('announcements/{announcement}', [AnnouncementController::class, 'update']);
            Route::delete('announcements/{announcement}', [AnnouncementController::class, 'destroy']);
        });

        // ── SUPER ADMIN ONLY ────────────────────
        Route::middleware('role:super_admin')->group(function () {

            // Dashboard
            Route::get('dashboard/admin',    [DashboardController::class, 'admin']);

            // Branches
            Route::post('branches',          [BranchController::class, 'store']);
            Route::put('branches/{branch}',  [BranchController::class, 'update']);
            Route::delete('branches/{branch}', [BranchController::class, 'destroy']);
// Routes management
Route::post('routes',            [RouteController::class, 'store']);
Route::put('routes/{route}',     [RouteController::class, 'update']);
Route::delete('routes/{route}',  [RouteController::class, 'destroy']);

// Drivers management
Route::get('drivers',            [DriverController::class, 'index']);
Route::get('drivers/{driver}',   [DriverController::class, 'show']);
Route::post('drivers',           [DriverController::class, 'store']);
Route::put('drivers/{driver}',   [DriverController::class, 'update']);
Route::delete('drivers/{driver}',[DriverController::class, 'destroy']);

// Seats management
Route::post('seats/block',       [SeatController::class, 'block']);
Route::post('seats/unblock',     [SeatController::class, 'unblock']);

// Reviews management
Route::put('reviews/{review}/approve', [ReviewController::class, 'approve']);
Route::delete('reviews/{review}',      [ReviewController::class, 'destroy']);
            // Vehicles (all)
            Route::get('vehicles',           [VehicleController::class, 'index']);
            Route::get('vehicles/{vehicle}', [VehicleController::class, 'show']);
        });
    });
});