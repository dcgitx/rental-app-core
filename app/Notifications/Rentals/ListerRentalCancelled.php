<?php

namespace App\Notifications\Rentals;

use App\Actions\Email\EmailEnabled;
use App\Actions\Email\LogEmailSent;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;

class ListerRentalCancelled extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        protected Rental $rental,
    ) {}

    /**
     * Determine whether or not to send the notification
     */
    public function shouldSend(): bool
    {
        return (new EmailEnabled)->handle('Lister Rental Cancelled');
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification
     */
    public function toMail(object $notifiable): MailMessage
    {

        (new LogEmailSent)->handle('Lister Rental Cancelled');

        if ($notifiable->preferred_language) {
            App::setLocale($notifiable->preferred_language);
        }

        return (new MailMessage)
            ->subject('Rental CANCELLED for - '.$this->rental->rental_item_title.' by the item lister')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('Your booked rental for '.$this->rental->rental_item_title.' on rent-locally.com has unfortunatley been cancelled by the lister.')
            ->line('Request Details:')
            ->line('Rental Id: #'.$this->rental->id)
            ->line('From: '.Carbon::parse($this->rental->start_date)->translatedFormat('jS F Y'))
            ->line('To: '.Carbon::parse($this->rental->end_date)->translatedFormat('jS F Y'))
            ->line('You will receive a full refund of €'.number_format((float) $this->rental->total_price, 2).' in a few minutes.')
            ->line('Thank you for using rent-locally.com!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
