<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TermiiService
{
    protected string $apiKey;
    protected string $senderId;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey   = env('TERMII_API_KEY');
        $this->senderId = env('TERMII_SENDER_ID', 'BenueLinks');
        $this->baseUrl  = env('TERMII_BASE_URL', 'https://api.ng.termii.com/api');
    }

    // Send SMS
    public function send(string $phone, string $message): bool
    {
        try {
            $response = Http::post($this->baseUrl . '/sms/send', [
                'api_key'  => $this->apiKey,
                'to'       => $phone,
                'from'     => $this->senderId,
                'sms'      => $message,
                'type'     => 'plain',
                'channel'  => 'generic',
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Termii SMS Error: ' . $e->getMessage());
            return false;
        }
    }

    // Send booking confirmation SMS
    public function sendBookingConfirmation(
        string $phone,
        string $passengerName,
        string $reference,
        string $route,
        string $departureTime,
        string $seatNumbers
    ): bool {
        $message = "Dear {$passengerName}, your BenueLinks booking is CONFIRMED!\n" .
                   "Ref: {$reference}\n" .
                   "Route: {$route}\n" .
                   "Departure: {$departureTime}\n" .
                   "Seats: {$seatNumbers}\n" .
                   "Show this SMS at boarding. Safe travels!";

        return $this->send($phone, $message);
    }

    // Send booking cancellation SMS
    public function sendCancellationSMS(
        string $phone,
        string $passengerName,
        string $reference
    ): bool {
        $message = "Dear {$passengerName}, your BenueLinks booking {$reference} " .
                   "has been cancelled. Your refund will be processed within 48 hours. " .
                   "Contact us: 0800-BENUELINKS";

        return $this->send($phone, $message);
    }

    // Send charter status SMS
    public function sendCharterStatus(
        string $phone,
        string $clientName,
        string $reference,
        string $status
    ): bool {
        $message = "Dear {$clientName}, your BenueLinks charter request {$reference} " .
                   "has been {$status}. " .
                   "Contact your branch manager for details. Thank you!";

        return $this->send($phone, $message);
    }

    // Send OTP
    public function sendOTP(string $phone, string $otp): bool
    {
        $message = "Your BenueLinks verification code is: {$otp}. " .
                   "Valid for 10 minutes. Do not share this code.";

        return $this->send($phone, $message);
    }
}