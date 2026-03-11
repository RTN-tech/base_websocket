<?php

namespace App\Utils;

use Illuminate\Http\Request;

class ExtractFiltre
{

    public static function extractFilter(Request $request, array $keys = [])
    {
        $filters = [
            'per_page' => $request->input('per_page', config("app.pagination.per_page")) ,
            'search' => $request->input('search', ''),
            'current_page' => $request->input('page', 1),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
        ];

        foreach ($keys as $key) {
            $filters[$key] = $request->input($key);
        }

        return $filters;
    }
}
