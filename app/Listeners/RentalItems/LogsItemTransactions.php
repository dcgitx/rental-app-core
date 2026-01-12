<?php

namespace App\Listeners\RentalItems;

use App\Actions\Transactions\LogItemTransaction;
use App\DTOs\ItemTransactionDto;
use App\Enums\ItemTransactionType;
use App\Events\RentalItems\ItemAdminReviewRequiredEvent;
use App\Events\RentalItems\RentalItemApprovedEvent;
use App\Events\RentalItems\RentalItemCreatedEvent;
use App\Events\RentalItems\RentalItemRejectedEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Events\Dispatcher;

class LogsItemTransactions implements ShouldQueue
{
    public function __construct(private LogItemTransaction $logItemTransaction) {}

    public function subscribe(Dispatcher $events): array
    {
        return [
            RentalItemApprovedEvent::class => 'handleRentalItemApproved',
            RentalItemRejectedEvent::class => 'handleRentalItemRejected',
            RentalItemCreatedEvent::class => 'handleRentalItemCreated',
            ItemAdminReviewRequiredEvent::class => 'handleAdminReviewRequired',
        ];
    }

    public function handleRentalItemCreated(RentalItemCreatedEvent $event): void
    {
        $transaction = new ItemTransactionDto(
            rentalItemId: $event->rentalItem->id,
            userId: $event->rentalItem->user_id,
            type: ItemTransactionType::ITEM_CREATED,
            fromStatus: $event->currentStatus,
            toStatus: $event->rentalItem->status,
        );

        $this->logItemTransaction->handle($transaction, $event->timestamp);
    }

    public function handleRentalItemApproved(RentalItemApprovedEvent $event): void
    {
        if ($event->userId) {
            $type = ItemTransactionType::ITEM_ADMIN_APPROVED;
        } else {
            $type = ItemTransactionType::ITEM_AUTO_APPROVED;
        }

        $transaction = new ItemTransactionDto(
            rentalItemId: $event->rentalItem->id,
            userId: $event->userId,
            type: $type,
            fromStatus: $event->currentStatus,
            toStatus: $event->rentalItem->status,
            comment: $event->reason,
        );

        $this->logItemTransaction->handle($transaction, $event->timestamp);
    }

    public function handleRentalItemRejected(RentalItemRejectedEvent $event): void
    {
        if ($event->userId) {
            $type = ItemTransactionType::ITEM_ADMIN_REJECTED;
        } else {
            $type = ItemTransactionType::ITEM_AUTO_REJECTED;
        }

        $transaction = new ItemTransactionDto(
            rentalItemId: $event->rentalItem->id,
            userId: $event->userId,
            type: $type,
            fromStatus: $event->currentStatus,
            toStatus: $event->rentalItem->status,
            comment: $event->reason,
        );

        $this->logItemTransaction->handle($transaction, $event->timestamp);
    }

    public function handleAdminReviewRequired(ItemAdminReviewRequiredEvent $event): void
    {
        $transaction = new ItemTransactionDto(
            rentalItemId: $event->rentalItem->id,
            type: ItemTransactionType::ADMIN_APPROVAL_REQUIRED,
            fromStatus: $event->currentStatus,
            toStatus: $event->rentalItem->status,
            comment: $event->reason,
        );

        $this->logItemTransaction->handle($transaction, $event->timestamp);
    }
}
