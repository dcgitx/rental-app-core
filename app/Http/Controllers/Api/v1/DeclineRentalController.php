<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\Rentals\ChangeRentalStatus;
use App\Enums\RentalStatus;
use App\Models\Rental;
use Illuminate\Http\Response;

class DeclineRentalController
{
    public function __invoke(Rental $rental, ChangeRentalStatus $changeRentalStatus): Response
    {
        $changeRentalStatus->handle($rental, RentalStatus::DECLINED);

        return response()->noContent();
    }
}
