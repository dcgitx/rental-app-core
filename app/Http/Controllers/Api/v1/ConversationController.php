<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\Chat\FindOrStoreNewConversation;
use App\Actions\Chat\GetUserConversations;
use App\Actions\Chat\StoreNewChatMessage;
use App\Events\Chat\ConversationCreatedEvent;
use App\Events\Chat\MessageSentEvent;
use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConversationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(GetUserConversations $getUserConversations)
    {
        $conversations = $getUserConversations->handle(Auth::user());

        return response()->json($conversations);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Rental $rental, Request $request)
    {
        $conversation = (new FindOrStoreNewConversation)->handle($rental);

        $isNew = $conversation->wasRecentlyCreated;

        $message = null;

        // Only create message if body is present
        if ($request->filled('body')) {

            $message = (new StoreNewChatMessage)->handle(
                $conversation,
                Auth::id(),
                $request->input('body')
            );

            $message->load('sender:id,username,avatar');

            MessageSentEvent::dispatch($conversation, $message);
        }

        if ($isNew) {
            $receiverId = $conversation->renter_id === Auth::id()
                ? $conversation->lister_id
                : $conversation->renter_id;

            ConversationCreatedEvent::dispatch($conversation, $receiverId);
        }

        $messages = $message
            ? [$message]
            : $conversation->messages()
                ->with('sender:id,username,avatar')
                ->orderBy('created_at', 'asc')
                ->get();

        return response()->json([
            'conversation' => $conversation,
            'messages' => $messages,
        ]);
    }

    public function markRead(Conversation $conversation)
    {
        $conversation->users()
            ->updateExistingPivot(Auth::id(), ['last_read_at' => now()]);

        return response()->json(['success' => true]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Conversation $conversation)
    {
        $conversation->load(['messages.sender']);

        return response()->json($conversation);
    }
}
