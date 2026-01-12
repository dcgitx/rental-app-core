<?php

namespace App\Http\Controllers\Api\v1\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class OAuthExchangeController
{
    public function exchange(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $data = Cache::pull("oauth_exchange:{$request->code}");

        abort_unless($data, 401);

        $user = User::findOrFail($data['user_id']);

        $response = response()->json([
            'user' => $user,
            'token' => $data['token'],
        ]);

        if (! empty($data['device_cookie'])) {
            $response->cookie(
                'device',
                $data['device_cookie'],
                525960
            );
        }

        return $response;
    }
}
