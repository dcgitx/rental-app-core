<?php

namespace App\Listeners\RentalItems;

use App\Actions\RentalItems\SetItemStatus;
use App\Enums\ItemStatus;
use App\Events\RentalItems\RentalItemApprovedEvent;
use App\Events\RentalItems\RentalItemRejectedEvent;
use Illuminate\Events\Dispatcher;

class SetsItemStatuses
{
    public function __construct(private SetItemStatus $setItemStatus) {}

    public function subscribe(Dispatcher $events): array
    {
        return [
            RentalItemApprovedEvent::class => 'handleRentalItemApproved',
            RentalItemRejectedEvent::class => 'handleRentalItemRejected',
        ];
    }

    public function handleRentalItemApproved(RentalItemApprovedEvent $event): void
    {
        $this->setItemStatus->handle(ItemStatus::ACTIVE, $event->rentalItem);
    }

    public function handleRentalItemRejected(RentalItemRejectedEvent $event): void
    {
        $this->setItemStatus->handle(ItemStatus::ITEM_REJECTED, $event->rentalItem);
    }
}
