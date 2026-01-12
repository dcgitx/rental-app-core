<?php

namespace App\Listeners\Rentals;

use App\Actions\Users\UserNotifications\LogUserNotification;
use App\DTOs\UserNotificationDto;
use App\Events\Rentals\ListerRentalCancelledEvent;
use App\Events\Rentals\RentalBookedEvent;
use App\Events\Rentals\RentalCompletedEvent;
use App\Events\Rentals\RentalDeclinedEvent;
use App\Events\Rentals\RentalExpiredEvent;
use App\Events\Rentals\RentalRequestedEvent;
use App\Events\Rentals\RenterRentalCancelledEvent;
use Illuminate\Events\Dispatcher;

class LogsUserNotifications
{
    public function __construct(
        private LogUserNotification $logUserNotification
    ) {}

    public function subscribe(Dispatcher $events): array
    {
        return [
            RentalRequestedEvent::class => 'handleRentalRequested',
            RentalBookedEvent::class => 'handleRentalBooked',
            RenterRentalCancelledEvent::class => 'handleRenterCancelled',
            ListerRentalCancelledEvent::class => 'handleListerCancelled',
            RentalDeclinedEvent::class => 'handleRentalDeclined',
            RentalExpiredEvent::class => [
                'notifyRenterRentalExpired',
                'notifyListerRentalExpired',
            ],
            RentalCompletedEvent::class => [
                'notifyRenterRentalCompleted',
                'notifyListerRentalCompleted',
            ],
        ];
    }

    private function notify(
        int $userId,
        string $title,
        string $description,
        object $event,
    ): void {
        $dto = new UserNotificationDto(
            userId: $userId,
            title: $title,
            rentalId: $event->rental->id,
            description: $description,
            redirectUrl: isset($event->rental) ? "/rental/{$event->rental->id}" : null,
        );

        $this->logUserNotification->handle($dto);
    }

    // --------------------handle events-----------------------------

    public function handleRentalRequested(RentalRequestedEvent $event): void
    {
        $this->notify(
            userId: $event->rental->lister->id,
            title: 'New Rental Requested',
            description: 'Rental requested for '.$event->rental->rental_item_title,
            event: $event
        );
    }

    public function handleRentalBooked(RentalBookedEvent $event): void
    {
        $this->notify(
            userId: $event->rental->requestor->id,
            title: 'Rental Request Accepted',
            description: 'Your rental request for '.$event->rental->rental_item_title.' has been accepted.',
            event: $event
        );
    }

    public function handleListerCancelled(ListerRentalCancelledEvent $event): void
    {
        $this->notify(
            userId: $event->rental->requestor->id,
            title: 'Rental Cancelled',
            description: 'Your rental request for '.$event->rental->rental_item_title.' has been cancelled.',
            event: $event
        );
    }

    public function handleRenterCancelled(RenterRentalCancelledEvent $event): void
    {
        $this->notify(
            userId: $event->rental->lister->id,
            title: 'Rental Cancelled',
            description: 'Upcoming rental for '.$event->rental->rental_item_title.' has been cancelled.',
            event: $event
        );
    }

    public function handleRentalDeclined(RentalDeclinedEvent $event): void
    {
        $this->notify(
            userId: $event->rental->requestor->id,
            title: 'Rental Request Declined',
            description: 'Your rental request for '.$event->rental->rental_item_title.' has been declined.',
            event: $event
        );
    }

    public function notifyRenterRentalExpired(RentalExpiredEvent $event): void
    {
        $this->notify(
            userId: $event->rental->requestor->id,
            title: 'Rental Request Expired',
            description: 'Your rental request for '.$event->rental->rental_item_title.' has expired.',
            event: $event
        );
    }

    public function notifyListerRentalExpired(RentalExpiredEvent $event): void
    {
        $this->notify(
            userId: $event->rental->lister->id,
            title: 'Rental Request Declined',
            description: 'The rental request for '.$event->rental->rental_item_title.' has been declined.',
            event: $event
        );
    }

    public function notifyRenterRentalCompleted(RentalCompletedEvent $event): void
    {
        $this->notify(
            userId: $event->rental->requestor->id,
            title: 'Rental Completed',
            description: 'Your rental of '.$event->rental->rental_item_title.' is completed.',
            event: $event
        );
    }

    public function notifyListerRentalCompleted(RentalCompletedEvent $event): void
    {
        $this->notify(
            userId: $event->rental->lister->id,
            title: 'Rental Completed',
            description: 'Your rental of '.$event->rental->rental_item_title.' is completed.',
            event: $event
        );
    }
}
