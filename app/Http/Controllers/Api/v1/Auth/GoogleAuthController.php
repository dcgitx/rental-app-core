<?php

namespace App\Http\Controllers\Api\v1\Auth;

use App\Actions\Auth\ResolveUserFromGoogle;
use App\Actions\Users\UserDevices\CheckForNewDevice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController
{
    /**
     * Redirect the user to Google for authentication (SPA).
     */
    public function redirect(): RedirectResponse
    {
        return redirect(
            Socialite::driver('google')->redirect()->getTargetUrl()
        );
    }

    public function callback(
        Request $request,
        ResolveUserFromGoogle $resolveUserFromGoogle,
        CheckForNewDevice $checkForNewDevice,
    ) {
        /** @var \Laravel\Socialite\Two\User $googleUser */
        $googleUser = Socialite::driver('google')->user();

        $user = $resolveUserFromGoogle->handle($googleUser);

        // ---- SPA AUTH BEGINS HERE ----

        // Create Sanctum token
        $token = $user->createToken('rl_spa')->plainTextToken;

        // Device tracking (reuse existing logic)
        $newDevice = $checkForNewDevice->handle($request, $user);

        // One-time exchange code
        $exchangeCode = Str::random(64);

        Cache::put(
            "oauth_exchange:{$exchangeCode}",
            [
                'user_id' => $user->id,
                'token' => $token,
                'device_cookie' => $newDevice,
            ],
            now()->addMinute() // short TTL
        );

        // Redirect back to SPA
        return redirect(
            rtrim(config('app.public_url'), '/').'/oauth/google/callback?code='.$exchangeCode
        );
    }
}
