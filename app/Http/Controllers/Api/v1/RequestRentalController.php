<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\Stripe\Payments\In\ApiAuthRentalRequestPayment;
use App\Http\Requests\StoreRentalRequest;

class RequestRentalController
{
    public function __invoke(StoreRentalRequest $request, ApiAuthRentalRequestPayment $authPayment)
    {
        $intent = $authPayment->handle($request->validated());

        return response()->json([
            'client_secret' => $intent->client_secret,
            'payment_intent_id' => $intent->id,
        ]);
    }
}
