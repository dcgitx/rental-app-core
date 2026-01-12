<?php

namespace App\Models;

use App\Actions\Email\EmailEnabled;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\Notification;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'surname',
        'username',
        'user_address_id',
        'email',
        'phone_number',
        'phone_otp',
        'phone_otp_expires_at',
        'phone_verified_at',
        'password',
        'avatar',
        'cover_image',
        'is_suspended',
        'verification_id',
        'verification_status',
        'is_identified',
        'is_admin',
        'can_list',
        'can_rent',
        'suspension_expires',
        'last_login_date',
        'news_email',
        'promo_email',
        'email_verified_at',
        'vat_number',
        'preferred_language',
        'google_id',
        'can_change_password',
        'listing_fee',
        'rental_fee',
        'last_active_at',
        'stripe_account_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'verification_id',
        'phone_otp',
        'phone_otp_expires_at',
        'phone_verified_at',
    ];

    protected $with = ['languages'];

    protected static function booted()
    {
        if (app()->environment('testing')) {
            return;
        }

        $enabled = (new EmailEnabled)->handle('Email Verification');

        static::created(function (User $user) use ($enabled) {
            if (! $enabled == true && is_null($user->email_verified_at)) {
                $user->update(['email_verified_at' => now()]);
            }
        });
    }

    /**
     * Route notifications for the Vonage channel.
     */
    public function routeNotificationForVonage(Notification $notification): string
    {
        return $this->phone_number;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->is_admin ? true : false;
    }

    /**
     * @return BelongsTo<StripeAccount, User>
     */
    public function stripeAccount(): BelongsTo
    {
        return $this->belongsTo(StripeAccount::class);
    }

    /**
     * @return HasMany<UserAddress, User>
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    /**
     * @return BelongsToMany<User, UserLanguage>
     */
    public function languages(): BelongsToMany
    {
        return $this->belongsToMany(UserLanguage::class);
    }

    public function rentalItems(): HasMany
    {
        return $this->hasMany(RentalItem::class);
    }

    public function rentalsInProgress(): HasMany
    {
        return $this->hasMany(Rental::class, 'item_owner_id');
    }

    /*public function favourites()
    {
        return $this->belongsToMany(RentalItem::class, 'user_favourites');
    }*/

    public function favourites()
    {
        return $this->hasMany(UserFavourite::class);
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_user')
            ->withPivot('last_read_at')
            ->withTimestamps();
    }
}
