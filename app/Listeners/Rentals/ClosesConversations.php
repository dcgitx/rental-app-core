<?php

namespace App\Listeners\Rentals;

use App\Actions\Chat\CloseRentalConversation;
use App\Events\Rentals\ListerRentalCancelledEvent;
use App\Events\Rentals\RentalCompletedEvent;
use App\Events\Rentals\RentalDeclinedEvent;
use App\Events\Rentals\RentalExpiredEvent;
use App\Events\Rentals\RenterRentalCancelledEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Events\Dispatcher;

class ClosesConversations implements ShouldQueue
{
    public function __construct(private CloseRentalConversation $closeConversation) {}

    public function subscribe(Dispatcher $events): array
    {
        return [
            RenterRentalCancelledEvent::class => 'renterCancelled',
            ListerRentalCancelledEvent::class => 'listerCancelled',
            RentalDeclinedEvent::class => 'rentalDeclined',
            RentalExpiredEvent::class => 'rentalExpired',
            RentalCompletedEvent::class => 'rentalCompleted',
        ];
    }

    // -----------------------------------------------------------------------

    public function renterCancelled(RenterRentalCancelledEvent $event): void
    {
        $this->closeConversation->handle($event->rental->id);
    }

    // -----------------------------------------------------------------------

    public function listerCancelled(ListerRentalCancelledEvent $event): void
    {
        $this->closeConversation->handle($event->rental->id);
    }

    // -----------------------------------------------------------------------

    public function rentalDeclined(RentalDeclinedEvent $event): void
    {
        $this->closeConversation->handle($event->rental->id);
    }

    // -----------------------------------------------------------------------

    public function rentalExpired(RentalExpiredEvent $event): void
    {
        $this->closeConversation->handle($event->rental->id);
    }

    // -----------------------------------------------------------------------

    public function rentalCompleted(RentalCompletedEvent $event): void
    {
        $this->closeConversation->handle($event->rental->id);
    }
}
