<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsLetterSubscriber extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function getRouteKeyName()
    {
        return 'email';
    }

    public function getTimeAgoAttribute(): string
    {
        return Carbon::parse($this->getRawOriginal('created_at'), 'UTC')
            ->setTimezone('Europe/Berlin')
            ->diffForHumans();
    }
}
