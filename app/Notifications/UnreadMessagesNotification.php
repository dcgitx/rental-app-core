<?php

namespace App\Notifications;

use App\Actions\Email\LogEmailSent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;

class UnreadMessagesNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Collection $records)
    {
        $this->records = $records;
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
        // (new LogEmailSent)->handle('New Sign Up Attempted');

        /*if ($notifiable->preferred_language) {
            App::setLocale($notifiable->preferred_language);
        };*/

        $count = $this->records->count();

        return (new MailMessage)
            ->subject('You have unread conversations on rent-locally.com!')
            ->greeting('Hi '.$notifiable->name.',')
            ->line("You have {$count} unread conversation".($count === 1 ? '' : 's').' on rent-locally.com')
            ->action('Sign in to check your messages', public_url('/login'));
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
