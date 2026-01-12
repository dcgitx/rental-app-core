<?php

namespace App\Jobs\RentalItems\Tags;

use App\Models\ItemImage;
use App\Models\RentalItem;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class UpdateItemImageAltTextJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(protected RentalItem $rentalItem) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $tags = $this->rentalItem->tags()
            ->orderByDesc('score')
            ->orderByDesc('topicality')
            ->take(5)
            ->pluck('description')
            ->toArray();

        if (empty($tags)) {
            return;
        }

        $altText = 'Photo of '.implode(', ', array_slice($tags, 0, 3)).'.';

        ItemImage::where('rental_item_id', $this->rentalItem->id)
            ->update([
                'alt_image_sm' => $altText,
                'alt_image_md' => $altText,
                'alt_image_lg' => $altText,
            ]);
    }
}
