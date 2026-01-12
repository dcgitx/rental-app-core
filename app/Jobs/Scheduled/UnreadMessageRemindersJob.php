<?php

namespace App\Jobs\Scheduled;

use App\Enums\RentalStatus;
use App\Models\ConversationUser;
use App\Notifications\UnreadMessagesNotification;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Notification;

class UnreadMessageRemindersJob implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $unreadConversations = ConversationUser::query()
            ->whereHas(
                'rental',
                fn ($q) => $q->whereIn('status', RentalStatus::isMessagable())
            )
            ->whereHas(
                'user',
                fn ($q) => $q->whereNull('last_active_at')
                    ->orWhere('last_active_at', '<', now()->subHour())
            )
            ->whereHas('conversation.messages', function ($q) {
                $q->where(function ($sq) {
                    $sq->whereNull('conversation_user.last_read_at')
                        ->orWhereColumn('messages.created_at', '>', 'conversation_user.last_read_at');
                });
            })
            ->where(function ($q) {
                $q->whereNull('last_reminder_sent_at')
                    ->orWhere('last_reminder_sent_at', '<', now()->subDay());
            })
            ->where('reminders_complete', false)
            ->with(['user', 'conversation'])
            ->get();

        if ($unreadConversations->isNotEmpty()) {

            $unreadConversations->groupBy('user_id')->each(function ($records, $userId) {
                $user = $records->first()->user;

                Notification::send($user, new UnreadMessagesNotification($records));

                $records->each(function ($cu) {
                    $cu->update([
                        'last_reminder_sent_at' => now(),
                        'reminders_complete' => filled($cu->last_reminder_sent_at),
                    ]);
                });
            });
        }
    }
}
