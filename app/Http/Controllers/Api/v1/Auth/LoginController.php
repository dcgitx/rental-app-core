<?php

namespace App\Http\Controllers\Api\v1\Auth;

use App\Actions\Locale\SetLoginLocale;
use App\Actions\Users\UserDevices\CheckForNewDevice;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\ConversationUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LoginController
{
    public function __construct(private CheckForNewDevice $checkForNewDevice) {}

    /**
     * Handle an incoming authentication request.
     */
    public function __invoke(LoginRequest $request): JsonResponse
    {
        $request->authenticate();

        $user = $request->user();

        Model::withoutTimestamps(fn () => Auth::user()?->update(['last_login_date' => now()]));

        ConversationUser::where('user_id', Auth::id())
            ->whereNotNull('last_reminder_sent_at')
            ->update([
                'last_reminder_sent_at' => null,
                'reminders_complete' => false,
            ]);

        (new SetLoginLocale)->handle();

        $device = $this->checkForNewDevice->handle($request, Auth::user());

        $token = $user->createToken($device ?? 'rl_spa')->plainTextToken;

        return response()
            ->json([
                'user' => $request->user(),
                'token' => $token,
                'device' => $device,
            ])
            ->cookie('device', $device, 1051920);
    }
}
