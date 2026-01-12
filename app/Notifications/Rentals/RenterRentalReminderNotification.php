<?php

namespace App\Notifications\Rentals;

use App\Actions\Email\EmailEnabled;
use App\Actions\Email\LogEmailSent;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RenterRentalReminderNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(protected Rental $rental) {}

    /**
     * Determine whether or not to send the notification
     */
    public function shouldSend(): bool
    {
        return (new EmailEnabled)->handle('Renter Rental Reminder');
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
        (new LogEmailSent)->handle('Renter Rental Reminder');

        return (new MailMessage)
            ->subject('REMINDER your rental of - '.$this->rental->rental_item_title.' starts tomorrow!')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('Your booked rental for item:')
            ->line($this->rental->rental_item_title)
            ->line('Rental Id: #'.$this->rental->id)
            ->line('From: '.Carbon::parse($this->rental->start_date)->translatedFormat('jS F Y'))
            ->line('To: '.Carbon::parse($this->rental->end_date)->translatedFormat('jS F Y'))
            ->line('begins tomorrow ')
            ->line('Please contact the lister directly via rent-locally.com if you have further questions about your rental.')
            ->action('You can view the rental here', public_url('/rentals/booked'))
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
