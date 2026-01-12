<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\Users\GetUserDefaultAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Stripe\StripeClient;

class StripeConnectedAccountController
{
    public function create(): JsonResponse
    {
        $user = Auth::user();

        $defaultAddress = app(GetUserDefaultAddress::class)->handle($user);

        $countryCode = $defaultAddress
            ->getRelationValue('country')
            ->iso_2_name;

        $stripe = new StripeClient(config('services.stripe.api_key'));

        $publicUrl = rtrim(config('app.public_url'), '/');

        try {
            if ($user->stripe_account_id) {
                $accountId = $user->stripe_account_id;
            } else {
                $account = $stripe->accounts->create([
                    'type' => 'express',
                    'country' => $countryCode,
                    'email' => $user->email,
                    'capabilities' => [
                        'transfers' => ['requested' => true],
                    ],
                    'business_profile' => ['url' => 'https://rent-locally.com'],
                    'metadata' => [
                        'env' => config('app.env'),
                        'user_id' => $user->id,
                    ],
                    'settings' => [
                        'payouts' => [
                            'schedule' => [
                                'interval' => 'monthly',
                                'monthly_anchor' => 31,
                            ],
                        ],
                    ],
                ]);

                $user->update(['stripe_account_id' => $account->id]);

                $accountId = $account->id;
            }

            $accountLink = $stripe->accountLinks->create([
                'account' => $accountId,
                'refresh_url' => "{$publicUrl}/external/stripe/completed",
                'return_url' => "{$publicUrl}/external/stripe/completed",
                'type' => 'account_onboarding',
            ]);

            return response()->json([
                'url' => $accountLink->url,
            ]);

        } catch (\Throwable $e) {
            Log::error('Stripe connect error', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Unable to start onboarding. Please try again.',
            ], 500);
        }
    }

    public function show(): JsonResponse
    {
        $user = Auth::user();

        if (! $user->stripe_account_id) {
            return response()->json([
                'message' => 'No connected account found.',
            ], 404);
        }

        $stripe = new StripeClient(config('services.stripe.api_key'));

        $link = $stripe->accounts->createLoginLink($user->stripe_account_id);

        return response()->json([
            'url' => $link->url,
        ]);
    }
}
