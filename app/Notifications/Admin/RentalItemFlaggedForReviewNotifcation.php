<?php

namespace App\Notifications\Admin;

use App\Actions\Email\EmailEnabled;
use App\Actions\Email\LogEmailSent;
use App\Models\RentalItem;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RentalItemFlaggedForReviewNotifcation extends Notification implements ShouldQueue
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
        return (new EmailEnabled)->handle('Admin Item Flagged For Review');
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
        (new LogEmailSent)->handle('Admin Item Flagged For Review');

        return (new MailMessage)
            ->subject('New Rental Item Flagged For Review')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('New item')
            ->line($this->rentalItem->title)
            ->line('Has been flagged for Admin review. ')
            ->action('Review the Item Here', url('admin/rentalItem/show/'.$this->rentalItem->slug));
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
