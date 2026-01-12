<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory, HasUlids;

    protected $guarded = ['id'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'conversation_user')
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    public function renter()
    {
        return $this->belongsTo(User::class, 'renter_id');
    }

    public function lister()
    {
        return $this->belongsTo(User::class, 'lister_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function unreadCountFor(User|int $user): int
    {
        $userId = $user instanceof User ? $user->id : $user;

        $participant = $this->users()->where('users.id', $userId)->first();

        $lastRead = $participant?->pivot?->last_read_at;

        return $this->messages()
            ->when(
                $lastRead,
                fn ($q) => $q->where('created_at', '>', $lastRead),
                fn ($q) => $q
            )
            ->count();
    }
}
