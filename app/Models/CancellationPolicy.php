<?php

namespace App\Models;

use App\Traits\TracksUser;
use Illuminate\Database\Eloquent\Model;

class CancellationPolicy extends Model
{
    use TracksUser;

    protected $guarded = ['id'];
}
