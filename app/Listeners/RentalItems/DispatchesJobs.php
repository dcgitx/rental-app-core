<?php

namespace App\Listeners\RentalItems;

use App\Events\RentalItems\RentalItemApprovedEvent;
use App\Jobs\RentalItems\Tags\ConvertPendingItemTagsToItemTagsJob;
use App\Jobs\RentalItems\Tags\UpdateItemImageAltTextJob;
use Illuminate\Events\Dispatcher;

class DispatchesJobs
{
    public function subscribe(Dispatcher $events): array
    {
        return [
            RentalItemApprovedEvent::class => 'handleRentalItemApproved',
        ];
    }

    public function handleRentalItemApproved(RentalItemApprovedEvent $event): void
    {
        ConvertPendingItemTagsToItemTagsJob::dispatch($event->rentalItem->id);

        UpdateItemImageAltTextJob::dispatch($event->rentalItem)->delay(now()->addSeconds(60));
    }
}
