<?php

namespace App\Notifications\RentalRequests;

use App\Actions\Email\EmailEnabled;
use App\Actions\Email\LogEmailSent;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;

class RenterRentalRequested extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        protected Rental $rental
    ) {}

    /**
     * Determine whether or not to send the notification
     */
    public function shouldSend(): bool
    {
        return (new EmailEnabled)->handle('Renter Rental Requested');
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
        $languages = [];

        foreach ($notifiable->languages as $lang) {
            $languages[] = $lang->language;
        }

        (new LogEmailSent)->handle('Renter Rental Requested');

        /*if ($notifiable->preferred_language) {
            App::setLocale($notifiable->preferred_language);
        };*/
        return (new MailMessage)
            ->subject('Your Request to rent - '.$this->rental->rental_item_title.' has been sent!')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('Your request to '.$this->rental->lister->username.' to rent '.$this->rental->rental_item_title.' on rent-locally.com has been sent successfully!')
            ->line('Request Details:')
            ->line('Rental Id: #'.$this->rental->id)
            ->line('From: '.Carbon::parse($this->rental->start_date)->translatedFormat('l F dS Y'))
            ->line('To: '.Carbon::parse($this->rental->end_date)->translatedFormat('l F dS Y'))
            ->line('The item lister speaks the following languages: ')
            ->line(implode(', ', $languages))
            ->line('We have reserved: €'.number_format((float) $this->rental->total_price, 2).' using your payment method')
            ->line('We estimate you\'ll receive a response within the next 24hrs')
            ->action('View Request', public_url('/rental/'.$this->rental->id));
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
