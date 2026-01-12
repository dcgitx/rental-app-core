<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StripeAccount extends Model
{
    protected $guarded = ['id'];

    /**
     * @return BelongsTo<User, StripeAccount>
     */
    public function user(): BelongsTo
    {
        /** @var BelongsTo<User, StripeAccount> */
        return $this->belongsTo(User::class);
    }
}
