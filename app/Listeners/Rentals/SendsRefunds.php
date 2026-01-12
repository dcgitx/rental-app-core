<?php

namespace App\Listeners\Rentals;

use App\Actions\Stripe\Payments\Out\RentalRefund;
use App\Events\Rentals\ListerRentalCancelledEvent;
use App\Events\Rentals\RentalDeclinedEvent;
use App\Events\Rentals\RentalExpiredEvent;
use App\Events\Rentals\RenterRentalCancelledEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Events\Dispatcher;

class SendsRefunds implements ShouldQueue
{
    public function __construct(private RentalRefund $rentalRefund) {}

    public function subscribe(Dispatcher $events): array
    {
        $events = [
            RenterRentalCancelledEvent::class => 'handleRenterCancelled',
            ListerRentalCancelledEvent::class => 'handleListerCancelled',
            RentalDeclinedEvent::class => 'handleRentalDeclined',
            RentalExpiredEvent::class => 'handleRentalExpired',
        ];

        return $events;
    }

    // -----------------------------------------------------------------------

    public function handleRentalDeclined(RentalDeclinedEvent $event): void
    {
        $this->rentalRefund->handle($event->rental);
    }

    // -----------------------------------------------------------------------

    public function handleRentalExpired(RentalExpiredEvent $event): void
    {
        $this->rentalRefund->handle($event->rental);
    }

    // -----------------------------------------------------------------------

    public function handleRenterCancelled(RenterRentalCancelledEvent $event): void
    {
        $this->rentalRefund->handle($event->rental);
    }

    // -----------------------------------------------------------------------

    public function handleListerCancelled(ListerRentalCancelledEvent $event): void
    {
        $this->rentalRefund->handle($event->rental);
    }
}
