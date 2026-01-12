<?php

namespace App\Jobs\RentalItems\Tags;

use App\Models\ItemTag;
use App\Models\PendingItemTag;
use App\Models\RentalItem;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ConvertPendingItemTagsToItemTagsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $rentalItemId) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $pendingTags = PendingItemTag::where('rental_item_id', $this->rentalItemId)->get();

        if ($pendingTags->isEmpty()) {
            return;
        }

        $itemTagIds = [];

        foreach ($pendingTags as $pendingTag) {
            // Check for existing item tag
            $itemTag = ItemTag::where('mid', $pendingTag->mid)->first();

            if (! $itemTag) {
                $itemTag = ItemTag::create([
                    'mid' => $pendingTag->mid,
                    'description' => $pendingTag->description,
                    'score' => $pendingTag->score,
                    'topicality' => $pendingTag->topicality,
                ]);
            }

            $itemTagIds[] = $itemTag->id;
        }

        // Attach all tags (avoid duplicates via syncWithoutDetaching)
        $rentalItem = RentalItem::findOrFail($this->rentalItemId);

        $rentalItem->tags()->syncWithoutDetaching($itemTagIds);

        // Clean up pending tags
        PendingItemTag::where('rental_item_id', $this->rentalItemId)->delete();
    }
}
