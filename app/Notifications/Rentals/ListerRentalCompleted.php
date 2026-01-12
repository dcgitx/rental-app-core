<?php

namespace App\Notifications\Rentals;

use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ListerRentalCompleted extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        protected Rental $rental,
    ) {}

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
        $listerIncome = (float) $this->rental->rental_price - $this->rental->lister_fee;

        return (new MailMessage)
            ->subject('Rental COMPLETED for item - '.$this->rental->rental_item_title)
            ->greeting('Hi '.$notifiable->name.',')
            ->line('Your rental of:')
            ->line($this->rental->rental_item_title)
            ->line('Rental Id: #'.$this->rental->id)
            ->line('From: '.Carbon::parse($this->rental->start_date)->translatedFormat('jS F Y'))
            ->line('To: '.Carbon::parse($this->rental->end_date)->translatedFormat('jS F Y'))
            ->line('Is now completed!')
            ->line('Your payment of: €'.$listerIncome.' will be transferred to your account at the end of the month')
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
            // 'rental' => $this->rental
        ];
    }
}
