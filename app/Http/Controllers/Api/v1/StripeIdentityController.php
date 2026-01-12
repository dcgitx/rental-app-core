<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\Stripe\Identity\GetVerificationSession;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class StripeIdentityController
{
    public function handleIdentity(GetVerificationSession $getVerificationSession): JsonResponse
    {
        $user = User::where('id', Auth::id())->first();

        $session = $getVerificationSession->handle($user);

        return response()->json([
            'url' => $session->url,
        ]);
    }
}
