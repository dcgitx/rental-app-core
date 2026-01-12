<?php

use App\Jobs\Scheduled\CompleteRentalsJob;
use App\Jobs\Scheduled\ExpireRentalRequestsJob;
use App\Jobs\Scheduled\FindNewItemsForReviewJob;
use App\Jobs\Scheduled\SendRentalRemindersJob;
use App\Jobs\Scheduled\StartRentalsJob;
use App\Jobs\Scheduled\UnreadMessageRemindersJob;
use Illuminate\Support\Facades\Schedule;

Schedule::command('telescope:prune --hours=24')->daily();

// rental items
Schedule::job(new FindNewItemsForReviewJob)->everyFiveMinutes();

// rentals
Schedule::job(new ExpireRentalRequestsJob)->everyFiveMinutes();

Schedule::job(new UnreadMessageRemindersJob)->everyFiveMinutes();

Schedule::job(new SendRentalRemindersJob)->dailyAt('11:00')->timezone('Europe/Berlin');

Schedule::job(new StartRentalsJob)->dailyAt('10:00')->timezone('Europe/Berlin');

Schedule::job(new CompleteRentalsJob)->dailyAt('12:00')->timezone('Europe/Berlin');
