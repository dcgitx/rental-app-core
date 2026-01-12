<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class RentalCategory extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<RentalType, RentalCategory>
     */
    public function rentalType(): BelongsTo
    {
        /** @var BelongsTo<RentalType, RentalCategory> */
        return $this->belongsTo(RentalType::class);
    }

    /**
     * @return HasMany<RentalItem, RentalCategory>
     */
    public function rentalItems(): HasMany
    {
        return $this->hasMany(RentalItem::class);
    }
}
