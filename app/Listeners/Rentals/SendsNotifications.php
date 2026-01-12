<?php

namespace App\Listeners\Rentals;

use App\Events\Rentals\ListerRentalCancelledEvent;
use App\Events\Rentals\RentalBookedEvent;
use App\Events\Rentals\RentalCompletedEvent;
use App\Events\Rentals\RentalDeclinedEvent;
use App\Events\Rentals\RentalExpiredEvent;
use App\Events\Rentals\RentalRequestedEvent;
use App\Events\Rentals\RenterRentalCancelledEvent;
use App\Notifications\RentalRequests\ListerRentalRequested;
use App\Notifications\RentalRequests\RenterRentalRequested;
use App\Notifications\Rentals\ListerRentalCancelled;
use App\Notifications\Rentals\ListerRentalCompleted;
use App\Notifications\Rentals\ListerRentalExpired;
use App\Notifications\Rentals\RentalBooked;
use App\Notifications\Rentals\RentalDeclined;
use App\Notifications\Rentals\RenterRentalCancelled;
use App\Notifications\Rentals\RenterRentalCompleted;
use App\Notifications\Rentals\RenterRentalExpired;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Notification;

class SendsNotifications
{
    public function subscribe(Dispatcher $events): array
    {
        return [
            RentalRequestedEvent::class => 'handleRentalRequested',
            RentalBookedEvent::class => 'handleRentalBooked',
            RenterRentalCancelledEvent::class => 'handleRenterCancelled',
            ListerRentalCancelledEvent::class => 'handleListerCancelled',
            RentalDeclinedEvent::class => 'handleRentalDeclined',
            RentalExpiredEvent::class => 'handleRentalExpired',
            RentalCompletedEvent::class => 'handleRentalCompleted',
        ];
    }

    public function handleRentalRequested(RentalRequestedEvent $event)
    {
        Notification::send($event->rental->lister, new ListerRentalRequested($event->rental));

        Notification::send($event->rental->requestor, new RenterRentalRequested($event->rental));
    }

    public function handleRentalAccepted(RentalBookedEvent $event): void
    {
        Notification::send($event->rental->requestor, new RentalBooked($event->rental));
    }

    public function handleListerCancelled(ListerRentalCancelledEvent $event): void
    {
        Notification::send(
            $event->rental->requestor,
            new ListerRentalCancelled($event->rental)
        );
    }

    public function handleRenterCancelled(RenterRentalCancelledEvent $event): void
    {
        Notification::send(
            $event->rental->lister,
            new RenterRentalCancelled($event->rental, $event->fromStatus)
        );
    }

    public function handleRentalDeclined(RentalDeclinedEvent $event): void
    {
        Notification::send(
            $event->rental->requestor,
            new RentalDeclined($event->rental, $event->fromStatus)
        );
    }

    public function handleRentalExpired(RentalExpiredEvent $event): void
    {
        Notification::send($event->rental->lister, new ListerRentalExpired($event->rental));

        Notification::send($event->rental->requestor, new RenterRentalExpired($event->rental));
    }

    public function handleRentalCompleted(RentalCompletedEvent $event): void
    {
        Notification::send($event->rental->lister, new ListerRentalCompleted($event->rental));

        Notification::send($event->rental->requestor, new RenterRentalCompleted($event->rental));
    }
}
