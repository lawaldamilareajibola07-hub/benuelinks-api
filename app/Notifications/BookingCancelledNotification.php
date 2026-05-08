<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingCancelledNotification extends Notification
{
    use Queueable;

    public function __construct(public Booking $booking) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Booking Cancelled — ' . $this->booking->booking_reference)
            ->greeting('Hello ' . $this->booking->passenger_name . '!')
            ->line('Your BenueLinks booking has been cancelled.')
            ->line('**Booking Reference:** ' . $this->booking->booking_reference)
            ->line('**Cancellation Reason:** ' . ($this->booking->cancellation_reason ?? 'Not specified'))
            ->line('Your refund will be processed within 48 hours.')
            ->line('For assistance, call: 0800-BENUELINKS')
            ->salutation('BenueLinks Transport Team');
    }
}