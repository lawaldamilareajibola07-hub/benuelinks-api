<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Charter;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    // Initialize payment for a booking
    public function initializeBooking(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
        ]);

        $booking = Booking::findOrFail($request->booking_id);

        if ($booking->status === 'confirmed') {
            return response()->json([
                'success' => false,
                'message' => 'Booking is already paid',
            ], 400);
        }

        $reference = 'BNL-PAY-' . strtoupper(Str::random(12));

        // Create pending payment record
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'user_id'    => $request->user()->id,
            'reference'  => $reference,
            'amount'     => $booking->total_amount,
            'method'     => 'paystack',
            'status'     => 'pending',
        ]);

        // Initialize Paystack transaction
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('PAYSTACK_SECRET_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.paystack.co/transaction/initialize', [
            'email'     => $booking->passenger_email ?? $request->user()->email,
            'amount'    => $booking->total_amount * 100, // Paystack uses kobo
            'reference' => $reference,
            'metadata'  => [
                'booking_reference' => $booking->booking_reference,
                'passenger_name'    => $booking->passenger_name,
                'trip_id'           => $booking->trip_id,
            ],
            'callback_url' => env('APP_URL') . '/api/v1/payments/verify',
        ]);

        if (!$response->successful()) {
            return response()->json([
                'success' => false,
                'message' => 'Payment initialization failed',
            ], 500);
        }

        $data = $response->json();

        return response()->json([
            'success'           => true,
            'message'           => 'Payment initialized',
            'payment_url'       => $data['data']['authorization_url'],
            'reference'         => $reference,
            'access_code'       => $data['data']['access_code'],
        ]);
    }

    // Initialize payment for a charter
    public function initializeCharter(Request $request)
    {
        $request->validate([
            'charter_id' => 'required|exists:charters,id',
            'type'       => 'required|in:deposit,full',
        ]);

        $charter = Charter::findOrFail($request->charter_id);

        if ($charter->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Charter must be approved before payment',
            ], 400);
        }

        $amount    = $request->type === 'deposit'
            ? $charter->deposit_amount
            : $charter->quoted_amount;

        $reference = 'CHT-PAY-' . strtoupper(Str::random(12));

        Payment::create([
            'charter_id' => $charter->id,
            'user_id'    => $request->user()->id,
            'reference'  => $reference,
            'amount'     => $amount,
            'method'     => 'paystack',
            'status'     => 'pending',
            'metadata'   => ['payment_type' => $request->type],
        ]);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('PAYSTACK_SECRET_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.paystack.co/transaction/initialize', [
            'email'     => $charter->client_email ?? $request->user()->email,
            'amount'    => $amount * 100,
            'reference' => $reference,
            'metadata'  => [
                'charter_reference' => $charter->charter_reference,
                'client_name'       => $charter->client_name,
                'payment_type'      => $request->type,
            ],
        ]);

        $data = $response->json();

        return response()->json([
            'success'     => true,
            'message'     => 'Charter payment initialized',
            'payment_url' => $data['data']['authorization_url'],
            'reference'   => $reference,
        ]);
    }

    // Verify payment
    public function verify(Request $request)
    {
        $request->validate([
            'reference' => 'required|string',
        ]);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('PAYSTACK_SECRET_KEY'),
        ])->get('https://api.paystack.co/transaction/verify/' . $request->reference);

        if (!$response->successful()) {
            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed',
            ], 500);
        }

        $data = $response->json()['data'];

        $payment = Payment::where('reference', $request->reference)->firstOrFail();

        if ($data['status'] === 'success') {
            // Update payment
            $payment->update([
                'status'              => 'successful',
                'paystack_reference'  => $data['reference'],
                'paid_at'             => now(),
            ]);

            // Confirm booking if payment is for a booking
            if ($payment->booking_id) {
                $payment->booking->update(['status' => 'confirmed']);
            }

            // Update charter if payment is for charter
            if ($payment->charter_id) {
                $meta = $payment->metadata;
                if (isset($meta['payment_type']) && $meta['payment_type'] === 'full') {
                    $payment->charter->update(['status' => 'in_progress']);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment verified successfully',
                'payment' => $payment->load(['booking', 'charter']),
            ]);
        }

        $payment->update(['status' => 'failed']);

        return response()->json([
            'success' => false,
            'message' => 'Payment was not successful',
        ], 400);
    }

    // Paystack Webhook
    public function webhook(Request $request)
    {
        $secretKey = env('PAYSTACK_SECRET_KEY');
        $hash      = hash_hmac('sha512', $request->getContent(), $secretKey);

        if ($hash !== $request->header('x-paystack-signature')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $event = $request->event;
        $data  = $request->data;

        if ($event === 'charge.success') {
            $payment = Payment::where('reference', $data['reference'])->first();

            if ($payment && $payment->status !== 'successful') {
                $payment->update([
                    'status'             => 'successful',
                    'paystack_reference' => $data['reference'],
                    'paid_at'            => now(),
                ]);

                if ($payment->booking_id) {
                    $payment->booking->update(['status' => 'confirmed']);
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }

    // Process refund
    public function refund(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'reason'     => 'nullable|string',
        ]);

        $booking = Booking::findOrFail($request->booking_id);
        $payment = $booking->payment;

        if (!$payment || $payment->status !== 'successful') {
            return response()->json([
                'success' => false,
                'message' => 'No successful payment found for this booking',
            ], 400);
        }

        // Calculate refund amount based on policy
        $refundAmount = $this->calculateRefund($booking);

        // Process refund via Paystack
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('PAYSTACK_SECRET_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.paystack.co/refund', [
            'transaction'  => $payment->paystack_reference,
            'amount'       => $refundAmount * 100,
            'merchant_note'=> $request->reason ?? 'Booking cancellation refund',
        ]);

        if ($response->successful()) {
            $payment->update(['status' => 'refunded']);
            $booking->update(['status' => 'refunded']);

            return response()->json([
                'success'       => true,
                'message'       => 'Refund processed successfully',
                'refund_amount' => $refundAmount,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Refund failed. Please contact support.',
        ], 500);
    }

    // Get payment history
    public function history(Request $request)
    {
        $payments = Payment::with(['booking.trip.route', 'charter'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'success'  => true,
            'payments' => $payments,
        ]);
    }

    // Calculate refund amount based on policy
    private function calculateRefund(Booking $booking): float
    {
        $trip         = $booking->trip;
        $hoursToTrip  = now()->diffInHours($trip->departure_time, false);
        $totalAmount  = $booking->total_amount;
        $routeType    = $trip->route->type;

        // City ride — full refund if 2+ hours before
        if ($routeType === 'city') {
            return $hoursToTrip >= 2 ? $totalAmount : 0;
        }

        // Inter-state — deduct N500
        if ($routeType === 'inter_state') {
            return max(0, $totalAmount - 500);
        }

        // Charter — 30% non-refundable
        return $totalAmount * 0.70;
    }
}