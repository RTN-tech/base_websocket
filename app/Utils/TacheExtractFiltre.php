<?php

namespace App\Utils;

use Illuminate\Http\Request;

class TacheExtractFiltre extends ExtractFiltre
{
    public static function extractFilter(Request $request, array $keys = [])
    {
        $baseFilters = parent::extractFilter($request);
        $pttFilters = [
            'ptm_id' => $request->input('ptm_id', null),
        ];
        $pttFilters = array_filter($pttFilters);

        return array_merge($baseFilters, $pttFilters);
    }

}