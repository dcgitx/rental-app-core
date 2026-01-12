<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\Users\UserNotifications\GetUserNotifications;
use App\Http\Controllers\Controller;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class UserNotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(GetUserNotifications $getUserNotifications): JsonResponse
    {
        if (! Auth::check()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $notifications = $getUserNotifications->handle(Auth::id());

        return response()->json($notifications);
    }

    public function markRead(UserNotification $notification): Response
    {
        $notification->update(['is_read' => true]);

        return response()->noContent();
    }
}
