<?php

namespace App\Listeners;

use App\Events\User\UserNewDeviceEvent;
use App\Notifications\NewDeviceDetectedNotification;
use Illuminate\Support\Facades\Notification;

class UserNewDeviceDetected
{
    /**
     * Handle the event.
     */
    public function handle(UserNewDeviceEvent $event): void
    {
        Notification::send($event->user, new NewDeviceDetectedNotification($event->user));
    }
}
