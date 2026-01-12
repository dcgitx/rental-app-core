<?php

namespace App\Notifications\RentalItems;

use App\Actions\Email\EmailEnabled;
use App\Actions\Email\LogEmailSent;
use App\Models\RentalItem;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RentalItemRejectedNotification extends Notification implements ShouldQueue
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
        return (new EmailEnabled)->handle('New Item Rejected');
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
        (new LogEmailSent)->handle('New Item Rejected');

        return (new MailMessage)
            ->subject('Unfortuntely your recently uploaded rental item has been rejected')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('Your item - '.$this->rentalItem->title.' has been rejected by our internal moderation processes with the following comment...')
            ->line($this->rentalItem->latest_review_comment)
            ->line('You now have a priod of 14 days to update the item, which will resend it for review - after 14 days it will be deleted.')
            ->action('Review your item here', public_url('/rentalItem/'.$this->rentalItem->slug))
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
