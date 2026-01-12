<?php

namespace App\Notifications\RentalItems;

use App\Actions\Email\EmailEnabled;
use App\Actions\Email\LogEmailSent;
use App\Models\RentalItem;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RentalItemSubmittedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(protected RentalItem $rentalItem) {}

    /**
     * Determine whether or not to send the notification
     */
    public function shouldSend(): bool
    {
        return (new EmailEnabled)->handle('New Item Submitted');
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
        (new LogEmailSent)->handle('New Item Submitted');

        return (new MailMessage)
            ->subject('Your rental item has been submitted!')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('Thanks for submitting your new rental item '.$this->rentalItem->title.' to rent-locally.com')
            ->line('We\'ll send you an update when your item has been reviewed and is ready for renting!')
            ->action('Check the status of your item here', public_url('/lister/rentalItems/index'))
            ->line('Thank you for using rent-locally.com');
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
