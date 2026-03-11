<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait HasUserAccessContext
{
    protected function userAccessContext(): array
    {
        $user = Auth::user();

        return [
            'is_dna'  => $user?->isDNA() ?? false,
            'user_id' => $user?->id,
        ];
    }
}