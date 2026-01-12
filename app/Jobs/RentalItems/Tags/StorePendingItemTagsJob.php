<?php

namespace App\Jobs\RentalItems\Tags;

use App\Models\PendingItemTag;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class StorePendingItemTagsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected int $rentalItemId,
        protected array $labelAnnotations
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach ($this->labelAnnotations as $label) {
            PendingItemTag::firstOrCreate(
                [
                    'rental_item_id' => $this->rentalItemId,
                    'mid' => $label['mid'],
                ],
                [
                    'mid' => $label['mid'],
                    'description' => $label['description'],
                    'score' => round($label['score'], 3),
                    'topicality' => round($label['topicality'], 3) ?? 0,
                ]
            );
        }
    }
}
