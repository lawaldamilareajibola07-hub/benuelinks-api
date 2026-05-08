<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Driver;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = Review::with(['user', 'trip.route'])
            ->when($request->trip_id, fn($q) => $q->where('trip_id', $request->trip_id))
            ->when($request->approved, fn($q) => $q->where('is_approved', true))
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'reviews' => $reviews,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'trip_id'    => 'required|exists:trips,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:1000',
        ]);

        // Check if user already reviewed this trip
        $existing = Review::where('user_id', $request->user()->id)
            ->where('booking_id', $request->booking_id)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'You have already reviewed this trip',
            ], 400);
        }

        $review = Review::create([
            'user_id'    => $request->user()->id,
            'booking_id' => $request->booking_id,
            'trip_id'    => $request->trip_id,
            'rating'     => $request->rating,
            'comment'    => $request->comment,
            'is_approved'=> false,
        ]);

        // Update driver rating
        $trip   = $review->trip;
        $driver = $trip->driver;

        if ($driver) {
            $avgRating = Review::where('trip_id', $trip->id)
                ->avg('rating');
            $driver->update(['rating' => round($avgRating, 2)]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully. It will be published after approval.',
            'review'  => $review,
        ], 201);
    }

    // Approve review (admin/manager)
    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Review approved successfully',
        ]);
    }

    // Delete review
    public function destroy(Review $review)
    {
        $review->delete();

        return response()->json([
            'success' => true,
            'message' => 'Review deleted successfully',
        ]);
    }
}