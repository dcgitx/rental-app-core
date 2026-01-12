<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class UserLanguage extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function setLanguageAttribute(string $value): void
    {
        $this->attributes['language'] = Str::title($value);
    }

    public function setLocaleAttribute(string $value): void
    {
        $this->attributes['locale'] = strtolower($value);
    }

    /**
     * @return BelongsToMany<User, UserLanguage>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
