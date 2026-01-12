<?php

namespace App\Jobs\Scheduled;

use App\Actions\Rentals\ChangeRentalStatus;
use App\Enums\RentalStatus;
use App\Models\Rental;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class StartRentalsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct() {}

    /**
     * Execute the job.
     */
    public function handle(ChangeRentalStatus $changeRentalStatus): void
    {
        Rental::where('status', RentalStatus::BOOKED)
            ->whereDate('start_date', now())
            ->chunk(100, function ($rentals) use ($changeRentalStatus) {
                foreach ($rentals as $rental) {
                    $changeRentalStatus->handle($rental, RentalStatus::STARTED);
                }
            });
    }
}
