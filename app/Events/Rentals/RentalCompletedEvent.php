<?php

namespace App\Events\Rentals;

use App\Enums\RentalStatus;
use App\Models\Rental;
use Carbon\CarbonInterface;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RentalCompletedEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public Rental $rental,
        public RentalStatus $fromStatus,
        public CarbonInterface $timestamp,
    ) {
        $this->rental->loadMissing(['lister']);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("notifications.{$this->rental->requestor->id}"),
            new PrivateChannel("notifications.{$this->rental->lister->id}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'RentalCompleted';
    }
}
