<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserFavourite extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function rentalItem()
    {
        return $this->belongsTo(RentalItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
