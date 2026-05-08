<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingConfirmedNotification extends Notification
{
    use Queueable;

    public function __construct(public Booking $booking) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $trip  = $this->booking->trip;
        $route = $trip->route;

        return (new MailMessage)
            ->subject('Booking Confirmed — ' . $this->booking->booking_reference)
            ->greeting('Hello ' . $this->booking->passenger_name . '!')
            ->line('Your BenueLinks booking has been confirmed.')
            ->line('**Booking Reference:** ' . $this->booking->booking_reference)
            ->line('**Route:** ' . $route->origin . ' → ' . $route->destination)
            ->line('**Departure:** ' . $trip->departure_time->format('D, d M Y h:i A'))
            ->line('**Seats:** ' . implode(', ', $this->booking->seat_numbers))
            ->line('**Amount Paid:** ₦' . number_format($this->booking->total_amount, 2))
            ->action('View Booking', env('APP_URL') . '/bookings/' . $this->booking->booking_reference)
            ->line('Please present this email or your booking reference at boarding.')
            ->line('Thank you for choosing BenueLinks Transport!')
            ->salutation('BenueLinks Transport Team');
    }
}