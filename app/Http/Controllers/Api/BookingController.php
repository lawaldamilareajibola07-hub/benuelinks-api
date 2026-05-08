<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Trip;
use App\Models\Seat;
use App\Models\Passenger;
use App\Notifications\BookingConfirmedNotification;
use App\Notifications\BookingCancelledNotification;
use App\Services\TermiiService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['trip.route', 'trip.vehicle', 'payment'])
            ->when($request->user()->role === 'passenger',
                fn($q) => $q->where('user_id', $request->user()->id))
            ->when($request->user()->role === 'branch_manager',
                fn($q) => $q->where('branch_id', $request->user()->branch_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->get();

        return response()->json([
            'success'  => true,
            'bookings' => $bookings,
        ]);
    }

    public function show(Booking $booking)
    {
        return response()->json([
            'success' => true,
            'booking' => $booking->load([
                'trip.route',
                'trip.vehicle',
                'trip.driver.user',
                'passengers',
                'payment',
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'trip_id'          => 'required|exists:trips,id',
            'passenger_name'   => 'required|string',
            'passenger_phone'  => 'required|string',
            'passenger_email'  => 'nullable|email',
            'next_of_kin_name' => 'nullable|string',
            'next_of_kin_phone'=> 'nullable|string',
            'id_type'          => 'nullable|in:nin,voters_card,passport,drivers_license',
            'id_number'        => 'nullable|string',
            'seats_booked'     => 'required|integer|min:1',
            'seat_numbers'     => 'required|array',
            'seat_numbers.*'   => 'integer',
            'booking_type'     => 'sometimes|in:online,walk_in',
        ]);

        $trip = Trip::findOrFail($request->trip_id);

        // Check seat availability
        if ($trip->available_seats < $request->seats_booked) {
            return response()->json([
                'success' => false,
                'message' => 'Not enough seats available',
            ], 400);
        }

        // Check if seats are available
        $bookedSeats = Seat::where('trip_id', $trip->id)
            ->whereIn('seat_number', $request->seat_numbers)
            ->where('status', '!=', 'available')
            ->count();

        if ($bookedSeats > 0) {
            return response()->json([
                'success' => false,
                'message' => 'One or more selected seats are already taken',
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Create booking
            $booking = Booking::create([
                'booking_reference' => 'BNL-' . strtoupper(Str::random(10)),
                'user_id'           => $request->user()?->id,
                'trip_id'           => $trip->id,
                'branch_id'         => $trip->branch_id,
                'passenger_name'    => $request->passenger_name,
                'passenger_phone'   => $request->passenger_phone,
                'passenger_email'   => $request->passenger_email,
                'next_of_kin_name'  => $request->next_of_kin_name,
                'next_of_kin_phone' => $request->next_of_kin_phone,
                'id_type'           => $request->id_type,
                'id_number'         => $request->id_number,
                'seats_booked'      => $request->seats_booked,
                'seat_numbers'      => $request->seat_numbers,
                'total_amount'      => $trip->fare * $request->seats_booked,
                'status'            => 'pending',
                'booking_type'      => $request->booking_type ?? 'online',
            ]);

            // Create passenger records
            foreach ($request->seat_numbers as $seatNum) {
                Passenger::create([
                    'booking_id'  => $booking->id,
                    'name'        => $request->passenger_name,
                    'phone'       => $request->passenger_phone,
                    'seat_number' => $seatNum,
                    'id_type'     => $request->id_type,
                    'id_number'   => $request->id_number,
                ]);

                // Mark seat as booked
                Seat::where('trip_id', $trip->id)
                    ->where('seat_number', $seatNum)
                    ->update(['status' => 'booked', 'booking_id' => $booking->id]);
            }

            // Update available seats
            $trip->decrement('available_seats', $request->seats_booked);

            // Send SMS confirmation
            $termii = new TermiiService();
            $termii->sendBookingConfirmation(
                $request->passenger_phone,
                $request->passenger_name,
                $booking->booking_reference,
                $trip->route->origin . ' to ' . $trip->route->destination,
                $trip->departure_time->format('d M Y h:i A'),
                implode(', ', $request->seat_numbers)
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Booking created successfully',
                'booking' => $booking->load(['trip.route', 'passengers']),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Booking failed. Please try again.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    // Cancel booking
    public function cancel(Request $request, Booking $booking)
    {
        if ($booking->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Booking is already cancelled',
            ], 400);
        }

        $booking->update([
            'status'              => 'cancelled',
            'cancelled_at'        => now(),
            'cancellation_reason' => $request->reason,
        ]);

        // Send cancellation SMS
        $termii = new TermiiService();
        $termii->sendCancellationSMS(
            $booking->passenger_phone,
            $booking->passenger_name,
            $booking->booking_reference
        );

        // Free up seats
        Seat::where('trip_id', $booking->trip_id)
            ->whereIn('seat_number', $booking->seat_numbers)
            ->update(['status' => 'available', 'booking_id' => null]);

        // Restore available seats
        $booking->trip->increment('available_seats', $booking->seats_booked);

        return response()->json([
            'success' => true,
            'message' => 'Booking cancelled successfully',
        ]);
    }

    // Get booking by reference
    public function findByReference(Request $request)
    {
        $booking = Booking::where('booking_reference', $request->reference)
            ->with(['trip.route', 'trip.vehicle', 'passengers', 'payment'])
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'booking' => $booking,
        ]);
    }
}