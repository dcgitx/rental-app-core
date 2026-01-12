<?php

namespace App\Notifications\RentalRequests;

use App\Actions\Email\EmailEnabled;
use App\Actions\Email\LogEmailSent;
use App\Models\Rental;
use App\Models\TermsAndConditions;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;

class ListerRentalRequested extends Notification implements ShouldQueue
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
        return (new EmailEnabled)->handle('Lister Rental Requested');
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
        $languages = [];

        foreach ($notifiable->languages as $lang) {
            $languages[] = $lang->language;
        }

        (new LogEmailSent)->handle('Lister Rental Requested');

        $terms = TermsAndConditions::find($this->rental->terms_id);

        /*if ($notifiable->preferred_language) {
            App::setLocale($notifiable->preferred_language);
        };*/

        $listerIncome = (float) $this->rental->rental_price - $this->rental->lister_fee;

        return (new MailMessage)
            ->subject('You have a new rental request for - '.$this->rental->rental_item_title)
            ->greeting('Hi '.$notifiable->name.',')
            ->line('You have a new rental request from '.$this->rental->requestor->username.' for your item on rent-locally.com - '.$this->rental->rental_item_title)
            ->line('Request Details:')
            ->line('Rental Id: #'.$this->rental->id)
            ->line('From: '.Carbon::parse($this->rental->start_date)->translatedFormat('l F dS Y'))
            ->line('To: '.Carbon::parse($this->rental->end_date)->translatedFormat('l F dS Y'))
            ->line('This requestor speaks the following languages: ')
            ->line(implode(', ', $languages))
            ->line('Your income from this request would be: €'.$listerIncome)
            ->line('Please note this request will automatically expire on:')
            ->line(Carbon::parse($this->rental->request_expires_at)->translatedFormat('l F dS Y @H:i'))
            ->action('Approve/Reject this request', public_url('/rental/'.$this->rental->id))
            ->attach(
                storage_path("app/public/{$terms->path}"),
                [
                    'as' => 'Terms_and_conditions.pdf',
                    'mime' => 'application/pdf',
                ]
            );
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
