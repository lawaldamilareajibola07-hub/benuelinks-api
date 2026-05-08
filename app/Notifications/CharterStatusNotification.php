<?php

namespace App\Notifications;

use App\Models\Charter;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CharterStatusNotification extends Notification
{
    use Queueable;

    public function __construct(public Charter $charter) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $status  = ucfirst($this->charter->status);
        $subject = "Charter Request {$status} — {$this->charter->charter_reference}";

        $mail = (new MailMessage)
            ->subject($subject)
            ->greeting('Hello ' . $this->charter->client_name . '!')
            ->line("Your charter request has been **{$status}**.")
            ->line('**Charter Reference:** ' . $this->charter->charter_reference)
            ->line('**Route:** ' . $this->charter->pickup_location . ' → ' . $this->charter->destination)
            ->line('**Departure:** ' . $this->charter->departure_date->format('D, d M Y h:i A'));

        if ($this->charter->status === 'approved') {
            $mail->line('**Quoted Amount:** ₦' . number_format($this->charter->quoted_amount, 2))
                 ->line('**Deposit Required:** ₦' . number_format($this->charter->deposit_amount, 2))
                 ->action('Make Payment', env('APP_URL') . '/charters/' . $this->charter->charter_reference);
        }

        if ($this->charter->status === 'rejected') {
            $mail->line('**Reason:** ' . $this->charter->rejection_reason);
        }

        return $mail->line('Contact us: 0800-BENUELINKS | info@benuelinks.ng')
                    ->salutation('BenueLinks Transport Team');
    }
}