<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\Chat\StoreNewChatMessage;
use App\Events\Chat\MessageSentEvent;
use App\Http\Requests\StoreMessageRequest;
use App\Models\Conversation;
use Illuminate\Support\Facades\Auth;

class MessageController
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMessageRequest $request, Conversation $conversation)
    {
        $message = (new StoreNewChatMessage)->handle($conversation, Auth::id(), $request->validated('body'));

        $conversation->users()
            ->updateExistingPivot(Auth::id(), ['last_read_at' => now()]);

        broadcast(new MessageSentEvent($conversation, $message))->toOthers();

        return response()->json([
            'message' => $message->load('sender:id,name'),
        ]);
    }
}
