<?php

namespace App\Http\Controllers\Api\v1;

use App\Models\Conversation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UnreadConversationController
{
    public function __invoke()
    {
        $userId = Auth::id();

        $hasUnread = Conversation::whereHas(
            'users',
            fn ($q) => $q->where('user_id', $userId)
        )
            ->whereHas('messages', function ($q) use ($userId) {
                $q->where(function ($sq) use ($userId) {
                    $sq
                        // Messages newer than last_read_at
                        ->where('created_at', '>', function ($sub) use ($userId) {
                            $sub->select('last_read_at')
                                ->from('conversation_user')
                                ->whereColumn('conversation_id', 'conversations.id')
                                ->where('user_id', $userId)
                                ->limit(1);
                        })
                        // OR conversation_user row exists but last_read_at is NULL
                        ->orWhereExists(function ($sub) use ($userId) {
                            $sub->select(DB::raw(1))
                                ->from('conversation_user')
                                ->whereColumn('conversation_user.conversation_id', 'conversations.id')
                                ->where('conversation_user.user_id', $userId)
                                ->whereNull('conversation_user.last_read_at');
                        })
                        // OR conversation_user row doesn't exist at all
                        ->orWhereNotExists(function ($sub) use ($userId) {
                            $sub->select(DB::raw(1))
                                ->from('conversation_user')
                                ->whereColumn('conversation_user.conversation_id', 'conversations.id')
                                ->where('conversation_user.user_id', $userId);
                        });
                });
            })
            ->exists();

        return response()->json(['has_unread' => $hasUnread]);
    }
}
