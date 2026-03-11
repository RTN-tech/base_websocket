<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Log;

class ActionLogger
{
    public static function log($action, $user, $details = [])
    {
        Log::channel('actions')->info('ACTION_LOG', [
            'user_id'   => $user?->id,
            'user_name' => $user?->nom,
            'action'    => $action,
            'details'   => $details,
            'datetime'  => now()->toDateTimeString(),
        ]);
    }
}
