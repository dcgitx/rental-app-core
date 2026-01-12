<?php

namespace App\Listeners\Rentals;

use App\Actions\Transactions\LogRentalTransaction;

use App\DTOs\RentalTransactionDto;

use App\Enums\RentalStatus;
use App\Enums\RentalTransactionType;

use App\Events\Rentals\ListerRentalCancelledEvent;
use App\Events\Rentals\RentalBookedEvent;
use App\Events\Rentals\RentalCompletedEvent;
use App\Events\Rentals\RentalDeclinedEvent;
use App\Events\Rentals\RentalExpiredEvent;
use App\Events\Rentals\RentalRefundedEvent;
use App\Events\Rentals\RentalRequestedEvent;
use App\Events\Rentals\RenterRentalCancelledEvent;

use Illuminate\Events\Dispatcher;

class LogsRentalTransactions
{
    public function __construct(private LogRentalTransaction $logRentalTransaction) {}

    public function subscribe(Dispatcher $events): array
    {
        $events =  [
            RentalRequestedEvent::class => 'handleRentalRequested',
            RentalBookedEvent::class => 'handleRentalBooked',
            RenterRentalCancelledEvent::class => 'handleRenterCancelled',
            ListerRentalCancelledEvent::class => 'handleListerCancelled',
            RentalDeclinedEvent::class => 'handleRentalDeclined',
            RentalExpiredEvent::class => 'handleRentalExpired',
            RentalCompletedEvent::class => 'handleRentalCompleted',
            RentalRefundedEvent::class => 'handleRentalRefunded',
        ];

        return $events;
    }

    // -----------------------------------------------------------------------

    public function handleRentalRequested(RentalRequestedEvent $event)
    {
        $transaction = new RentalTransactionDto(
            rentalId: $event->rental->id,
            rentalItemId: $event->rental->rental_item_id,
            userId: $event->rental->requestor_id,
            transactionType: RentalTransactionType::RENTAL_REQUESTED,
            toStatus: RentalStatus::PENDING,
        );

        $this->logRentalTransaction->handle($transaction, $event->timestamp);
    }

    // -----------------------------------------------------------------------

    public function handleRentalAccepted(RentalBookedEvent $event): void
    {
        $transaction = new RentalTransactionDto(
            rentalId: $event->rental->id,
            rentalItemId: $event->rental->rental_item_id,
            userId: $event->rental->requestor_id,
            transactionType: RentalTransactionType::RENTAL_ACCEPTED,
            fromStatus: $event->fromStatus,
            toStatus: RentalStatus::BOOKED,
        );

        $this->logRentalTransaction->handle($transaction, $event->timestamp);
    }

    // -----------------------------------------------------------------------

    public function handleListerCancelled(ListerRentalCancelledEvent $event): void
    {
        $transaction = new RentalTransactionDto(
            rentalId: $event->rental->id,
            rentalItemId: $event->rental->rental_item_id,
            userId: $event->rental->requestor_id,
            transactionType: RentalTransactionType::LISTER_CANCELLED,
            fromStatus: $event->fromStatus,
            toStatus: RentalStatus::LISTER_CANCELLED,
        );

        $this->logRentalTransaction->handle($transaction, $event->timestamp);
    }

    // -----------------------------------------------------------------------

    public function handleRenterCancelled(RenterRentalCancelledEvent $event): void
    {
        $transaction = new RentalTransactionDto(
            rentalId: $event->rental->id,
            rentalItemId: $event->rental->rental_item_id,
            userId: $event->rental->requestor_id,
            transactionType: RentalTransactionType::RENTER_CANCELLED,
            fromStatus: $event->fromStatus,
            toStatus: RentalStatus::RENTER_CANCELLED,
        );

        $this->logRentalTransaction->handle($transaction, $event->timestamp);
    }

    // -----------------------------------------------------------------------

    public function handleRentalDeclined(RentalDeclinedEvent $event): void
    {
        $transaction = new RentalTransactionDto(
            rentalId: $event->rental->id,
            rentalItemId: $event->rental->rental_item_id,
            userId: $event->rental->requestor_id,
            transactionType: RentalTransactionType::RENTAL_DECLINED,
            fromStatus: $event->fromStatus,
            toStatus: RentalStatus::DECLINED,
        );

        $this->logRentalTransaction->handle($transaction, $event->timestamp);
    }

    // -----------------------------------------------------------------------

    public function handleRentalExpired(RentalExpiredEvent $event): void
    {
        $transaction = new RentalTransactionDto(
            rentalId: $event->rental->id,
            rentalItemId: $event->rental->rental_item_id,
            userId: $event->rental->requestor_id,
            transactionType: RentalTransactionType::RENTAL_EXPIRED,
            fromStatus: $event->fromStatus,
            toStatus: RentalStatus::EXPIRED,
        );

        $this->logRentalTransaction->handle($transaction, $event->timestamp);
    }

    // -----------------------------------------------------------------------

    public function handleRentalCompleted(RentalCompletedEvent $event): void
    {
        $transaction = new RentalTransactionDto(
            rentalId: $event->rental->id,
            rentalItemId: $event->rental->rental_item_id,
            userId: $event->rental->requestor_id,
            transactionType: RentalTransactionType::RENTAL_COMPLETED,
            fromStatus: $event->fromStatus,
            toStatus: RentalStatus::EXPIRED,
        );

        $this->logRentalTransaction->handle($transaction, $event->timestamp);
    }

    // -----------------------------------------------------------------------

    public function handleRentalRefunded(RentalRefundedEvent $event): void
    {
        $transaction = new RentalTransactionDto(
            rentalId: $event->rental->id,
            rentalItemId: $event->rental->rental_item_id,
            transactionType: RentalTransactionType::RENTAL_REFUNDED,
            fromStatus: $event->rental->status,
            toStatus: RentalStatus::REFUNDED,
        );

        $this->logRentalTransaction->handle($transaction, $event->timestamp);
    }
}
