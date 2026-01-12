<?php

namespace App\Listeners\RentalItems;

use App\Events\RentalItems\ItemAdminReviewRequiredEvent;
use App\Events\RentalItems\RentalItemApprovedEvent;
use App\Events\RentalItems\RentalItemCreatedEvent;
use App\Events\RentalItems\RentalItemRejectedEvent;
use App\Models\User;
use App\Notifications\Admin\RentalItemFlaggedForReviewNotifcation;
use App\Notifications\RentalItems\RentalItemApprovedNotification;
use App\Notifications\RentalItems\RentalItemRejectedNotification;
use App\Notifications\RentalItems\RentalItemSubmittedNotification;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Notification;

class SendsNotifications
{
    public function subscribe(Dispatcher $events): array
    {
        return [
            ItemAdminReviewRequiredEvent::class => 'handleAdminReviewRequired',
            RentalItemCreatedEvent::class => 'handleRentalItemCreated',
            RentalItemApprovedEvent::class => 'handleRentalItemApproved',
            RentalItemRejectedEvent::class => 'handleRentalItemRejected',
        ];
    }

    public function handleAdminReviewRequired(ItemAdminReviewRequiredEvent $event): void
    {
        $admins = User::where('is_admin', true)->get();

        Notification::send(
            $admins,
            new RentalItemFlaggedForReviewNotifcation($event->rentalItem)
        );
    }

    public function handleRentalItemCreated(RentalItemCreatedEvent $event): void
    {
        Notification::send(
            $event->rentalItem->user,
            new RentalItemSubmittedNotification($event->rentalItem)
        );
    }

    public function handleRentalItemApproved(RentalItemApprovedEvent $event): void
    {
        Notification::send(
            $event->rentalItem->user,
            new RentalItemApprovedNotification($event->rentalItem)
        );
    }

    public function handleRentalItemRejected(RentalItemRejectedEvent $event): void
    {
        Notification::send(
            $event->rentalItem->user,
            new RentalItemRejectedNotification($event->rentalItem)
        );
    }
}
