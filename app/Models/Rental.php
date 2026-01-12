<?php

namespace App\Models;

use App\Casts\Money;
use App\Enums\RentalStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Rental extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $with = ['requestor'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rental_price' => Money::class,
            'platform_fee' => Money::class,
            'vat' => Money::class,
            'total_price' => Money::class,
            'refund_amount' => Money::class,
            'status' => RentalStatus::class,
        ];
    }

    public function requestor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requestor_id')
            ->with('languages')
            ->select(['id', 'name', 'username', 'email']);
    }

    public function lister(): BelongsTo
    {
        return $this->belongsTo(User::class, 'item_owner_id')
            ->with('languages')
            ->select(['id', 'name', 'username', 'email', 'stripe_account_id']);
    }

    public function rentalItem(): BelongsTo
    {
        return $this->belongsTo(RentalItem::class);
    }

    public function conversation(): HasOne
    {
        return $this->hasOne(Conversation::class);
    }

    public function terms(): BelongsTo
    {
        return $this->belongsTo(TermsAndConditions::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(RentalTransaction::class)->orderBy('created_at', 'asc');
    }
}
