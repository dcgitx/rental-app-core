<?php

namespace App\Notifications;

use App\Actions\Email\LogEmailSent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;

class NewSignUpAttempted extends Notification implements ShouldQueue
{
    use Queueable;

    protected $existsType;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $existsType)
    {
        $this->existsType = $existsType;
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
        (new LogEmailSent)->handle('New Sign Up Attempted');

        if ($notifiable->preferred_language) {
            App::setLocale($notifiable->preferred_language);
        }

        return (new MailMessage)
            ->subject('New sign up attempt - rent-locally.com')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('There has just been an attempt to sign up to rent-locally.com using this email address but it appears you already have an account created with '.$this->existsType.'.')
            ->line('If this was not you please contact us, if it was you please sign in'.($this->existsType == 'us' ? '.' : ' with '.$this->existsType.'.'))
            ->action('Sign in Here', public_url('/login'));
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
