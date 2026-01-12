<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\Rentals\ChangeRentalStatus;
use App\Enums\RentalStatus;
use App\Models\Rental;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class CancelRentalController
{
    public function __invoke(Rental $rental, ChangeRentalStatus $changeRentalStatus): Response
    {
        $user = Auth::user();

        if ($user->id === $rental->item_owner_id) {
            $status = RentalStatus::LISTER_CANCELLED;
        } else {
            $status = RentalStatus::RENTER_CANCELLED;
        }

        $changeRentalStatus->handle($rental, $status);

        return response()->noContent();
    }
}
