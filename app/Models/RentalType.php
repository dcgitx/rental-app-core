<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class RentalType extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    /**
     * Undocumented function
     *
     * @return HasMany<RentalCategory, RentalType>
     */
    public function rentalCategories(): HasMany
    {
        /** @var HasMany<RentalCategory, RentalType> */
        return $this->hasMany(RentalCategory::class);
    }
}
