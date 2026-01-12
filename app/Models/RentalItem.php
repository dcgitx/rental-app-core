<?php

namespace App\Models;

use App\Casts\Money;
use App\Enums\ItemStatus;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class RentalItem extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $with = ['images', 'userAddress'];

    protected $appends = ['distance_km'];

    protected $casts = [
        'price_per_day' => Money::class,
        'price_7_days' => Money::class,
        'price_30_days' => Money::class,
        'status' => ItemStatus::class,
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    #[Scope]
    protected function withDistance(Builder $query): Builder
    {
        $lat = null;
        $lng = null;

        if ($user = Auth::user()) {
            $address = UserAddress::where('user_id', $user->id)
                ->where('is_default', true)
                ->first();

            if ($address && $address->latitude && $address->longitude) {
                $lat = $address->latitude;
                $lng = $address->longitude;
            }
        }

        // Fallback to session
        $lat = $lat ?? session('latitude');
        $lng = $lng ?? session('longitude');

        if ($lat && $lng) {
            return $query->selectRaw(
                'rental_items.*, ST_Distance_Sphere(ua.location, ST_GeomFromText(?)) as distance_m',
                ["POINT($lng $lat)"]
            )->join('user_addresses as ua', 'ua.id', '=', 'rental_items.user_address_id')
                ->orderBy('distance_m', 'asc');
        }

        return $query;
    }

    #[Scope]
    protected function withDistanceFromCoords(
        Builder $query,
        ?float $lat,
        ?float $lng
    ): Builder {
        if (! $lat || ! $lng) {
            return $query;
        }

        return $query
            ->selectRaw(
                'rental_items.*, ST_Distance_Sphere(ua.location, ST_GeomFromText(?)) as distance_m',
                ["POINT($lng $lat)"]
            )
            ->join(
                'user_addresses as ua',
                'ua.id',
                '=',
                'rental_items.user_address_id'
            )
            ->orderBy('distance_m', 'asc');
    }

    public function getDistanceMAttribute(): ?int
    {
        return isset($this->attributes['distance_m'])
            ? round($this->attributes['distance_m'])
            : null;
    }

    public function getDistanceKmAttribute(): ?float
    {
        return isset($this->attributes['distance_m'])
            ? round($this->attributes['distance_m'] / 1000, 1)
            : null;
    }

    public function itemCondition(): BelongsTo
    {
        return $this->belongsTo(ItemCondition::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ItemImage::class);
    }

    public function rentalCategory(): BelongsTo
    {
        return $this->belongsTo(RentalCategory::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function userAddress(): BelongsTo
    {
        return $this->belongsTo(UserAddress::class, 'user_address_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(ItemTransaction::class)->orderBy('created_at', 'desc');
    }

    public function tags()
    {
        return $this->belongsToMany(ItemTag::class);
    }
}
