<?php

namespace App\Notifications\Rentals;

use App\Actions\Email\EmailEnabled;
use App\Actions\Email\LogEmailSent;
use App\Enums\RentalStatus;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;

class RenterRentalCancelled extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        protected Rental $rental,
        protected RentalStatus $fromStatus,
    ) {}

    /**
     * Determine whether or not to send the notification
     */
    public function shouldSend(): bool
    {
        return (new EmailEnabled)->handle('Renter Rental Cancelled');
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
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        (new LogEmailSent)->handle('Renter Rental Cancelled');

        /* if ($notifiable->preferred_language) {
            App::setLocale($notifiable->preferred_language);
        };*/

        return (new MailMessage)
            ->subject('Rental CANCELLED for item - '.$this->rental->rental_item_title)
            ->greeting('Hi '.$notifiable->name.',')
            ->line('Unfortunatley the '.$this->fromStatus->value.' rental for your item - '.$this->rental->rental_item_title)
            ->line('Rental Id: #'.$this->rental->id)
            ->line('From: '.Carbon::parse($this->rental->start_date)->translatedFormat('jS F Y'))
            ->line('To: '.Carbon::parse($this->rental->end_date)->translatedFormat('jS F Y'))
            ->line('has been cancelled by the renter. ')
            ->line('You don\'t need to do anything we\'ll refund the renter according to your cancellation policy and your item is automatically available to rent again between the above dates. ')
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
            'rental' => $this->rental,
        ];
    }
}
