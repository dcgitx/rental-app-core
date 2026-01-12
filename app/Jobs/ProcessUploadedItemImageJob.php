<?php

namespace App\Jobs;

use App\Actions\RentalItems\StoreRentalItemImages;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessUploadedItemImageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(protected string $image, protected string|int $rentalItemId, protected int $counter) {}

    /**
     * Execute the job.
     */
    public function handle(StoreRentalItemImages $store): void
    {
        $store->handle([$this->image], $this->rentalItemId, $this->counter);

        if (file_exists($this->image)) {
            unlink($this->image);
        }
    }
}
