<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemImage extends Model
{
    protected $guarded = ['id'];

    protected $hidden = [
        'id',
        'private_image_url',
        'rental_item_id',
        'created_at',
        'updated_at',
    ];
}
