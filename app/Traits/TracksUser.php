<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait TracksUser
{
    public static function bootTracksUser()
    {
        static::creating(function ($model) {
            if (Auth::check()) {
                $user = Auth::user();
                $model->created_by = $model->created_by ?? $user->name.' '.$user->surname;
                $model->created_by_id = $model->created_by_id ?? $user->id;
                $model->updated_by = $model->updated_by ?? $user->name.' '.$user->surname;
                $model->updated_by_id = $model->updated_by_id ?? $user->id;
            } else {
                $model->created_by = $model->created_by ?? 'SYSTEM';
                $model->created_by_id = $model->created_by_id ?? null;
                $model->updated_by = $model->updated_by ?? 'SYSTEM';
                $model->updated_by_id = $model->updated_by_id ?? null;
            }
        });

        static::updating(function ($model) {
            if (Auth::check()) {
                $user = Auth::user();
                $model->updated_by = $user->name.' '.$user->surname;
                $model->updated_by_id = $user->id;
            } else {
                $model->updated_by = 'SYSTEM';
                $model->updated_by_id = null;
            }
        });
    }
}
