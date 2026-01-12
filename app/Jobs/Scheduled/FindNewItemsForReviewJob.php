<?php

namespace App\Jobs\Scheduled;

use App\Jobs\ReviewNewRentalItemJob;
use App\Models\RentalItem;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class FindNewItemsForReviewJob implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        RentalItem::whereNull('auto_reviewed_at')->whereNull('admin_reviewed_at')
            ->chunk(50, function ($items) {
                $items->filter(fn ($item) => $item->images->count() === (int) $item->images_count)
                    ->each(fn ($item) => ReviewNewRentalItemJob::dispatch($item));
            });
    }
}
