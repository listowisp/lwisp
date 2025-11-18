<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Auth;

trait TracksUserStamps
{
    public static function bootTracksUserStamps(): void
    {
        static::creating(function ($model) {
            if (Auth::check()) {
                if (is_null($model->created_by)) {
                    $model->created_by = Auth::id();
                }
                if (is_null($model->updated_by)) {
                    $model->updated_by = Auth::id();
                }
            }
        });

        static::updating(function ($model) {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });
    }
}

