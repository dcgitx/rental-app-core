<?php

namespace App\Jobs\Scheduled;

use App\Enums\RentalStatus;
use App\Models\Rental;
use App\Notifications\Rentals\ListerRentalReminderNotification;
use App\Notifications\Rentals\RenterRentalReminderNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Notification;

class SendRentalRemindersJob implements ShouldQueue
{
    use Queueable;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Rental::where('status', RentalStatus::BOOKED)
            ->whereDate('start_date', now()->addDay())
            ->chunk(100, function ($rentals) {
                foreach ($rentals as $rental) {
                    Notification::send($rental->lister, new ListerRentalReminderNotification($rental));
                    Notification::send($rental->requestor, new RenterRentalReminderNotification($rental));
                }
            });
    }
}
