<?php

namespace App\Jobs;

use App\Actions\RentalItems\ItemModeration\GoogleVisionModeration;
use App\Actions\RentalItems\ItemModeration\OpenAIModeration;
use App\Actions\RentalItems\ItemModeration\RandomSpotCheckModeration;
use App\Events\RentalItems\ItemAdminReviewRequiredEvent;
use App\Events\RentalItems\RentalItemApprovedEvent;
use App\Models\RentalItem;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ReviewNewRentalItemJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(protected RentalItem $rentalItem) {}

    /**
     * Execute the job.
     */
    public function handle(
        GoogleVisionModeration $googleVisionModeration,
        RandomSpotCheckModeration $randomSpotCheck,
        OpenAIModeration $openAIModeration
    ): void {
        $failedGoogleModeration = $googleVisionModeration->handle($this->rentalItem);

        if ($failedGoogleModeration !== false) {

            $comment = 'Flagged by Google Vision - '.$failedGoogleModeration;

            ItemAdminReviewRequiredEvent::dispatch($this->rentalItem, $this->rentalItem->status, now(), $comment);

            $this->rentalItem->update([
                'auto_reviewed_at' => now(),
                'latest_review_comment' => $comment,
            ]);

            return;
        }

        $spotCheckRequired = $randomSpotCheck->handle();

        if ($spotCheckRequired === true) {

            $comment = 'Flagged for random spot check internally';

            ItemAdminReviewRequiredEvent::dispatch($this->rentalItem, $this->rentalItem->status, now(), $comment);

            $this->rentalItem->update([
                'auto_reviewed_at' => now(),
                'latest_review_comment' => $comment,
            ]);

            return;
        }

        $openAIModerationResult = $openAIModeration->handle($this->rentalItem);

        if ($openAIModerationResult && str_starts_with($openAIModerationResult, 'PASS')) {

            $comment = 'Approved by OpenAI - '.$openAIModerationResult;

            RentalItemApprovedEvent::dispatch($this->rentalItem, $this->rentalItem->status, now(), null, $comment);

            $this->rentalItem->update([
                'auto_reviewed_at' => now(),
                'latest_review_comment' => $comment,
            ]);

            return;
        } else {

            $comment = 'Flagged by OpenAI - '.$openAIModerationResult;

            ItemAdminReviewRequiredEvent::dispatch($this->rentalItem, $this->rentalItem->status, now(), $comment);

            $this->rentalItem->update([
                'auto_reviewed_at' => now(),
                'latest_review_comment' => $comment,
            ]);

            return;
        }
    }
}
