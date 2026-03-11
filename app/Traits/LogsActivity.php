<?php

namespace App\Traits;

use App\Services\ActivityLogger;

trait LogsActivity
{
    public static function bootLogsActivity()
    {
        static::created(function ($model) {
            ActivityLogger::log('creation', $model, null, $model->getAttributes());
        });

        static::updated(function ($model) {
            ActivityLogger::log('modification', $model, $model->getOriginal(), $model->getChanges());
        });

        static::deleted(function ($model) {
            ActivityLogger::log('suppression', $model, $model->getOriginal(), null);
        });
    }
}
