<?php

use App\Models\Conversation;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;

// Broadcast::routes(['middleware' => ['web', 'auth']]);

Broadcast::routes([
    'middleware' => ['web', 'auth:sanctum'],
]);

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    // Log::info("Broadcast auth check: user {$user->id}, channel {$id}");
    return (int) $user->id === (int) $id;
});

Broadcast::channel('conversation.{id}', function ($user, $id) {
    return Conversation::where('id', $id)
        ->whereHas('users', fn ($q) => $q->where('user_id', $user->id))
        ->exists();
});

Broadcast::channel('notifications.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('testing-chat', function () {
    return true; // public test
});
