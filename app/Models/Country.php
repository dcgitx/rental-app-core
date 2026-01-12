<?php

namespace App\Models;

use App\Casts\Upper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'iso_2_name' => Upper::class,
            'iso_3_name' => Upper::class,
            'vat_nubmer' => Upper::class,
        ];
    }

    /**
     * @return HasMany<Country, UserAddress>
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    public function ActiveAddresses(): HasMany
    {
        return $this->hasMany(UserAddress::class)->where('is_active', true);
    }
}
