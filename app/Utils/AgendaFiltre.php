<?php

namespace App\Utils;

use Illuminate\Http\Request;

class AgendaFiltre
{

    public static function extractFilter(Request $request, array $keys = [])
    {
        $filters = [
            'search' => $request->input('search', ''),
            'current_page' => $request->input('page', 1),
            'start_date' => $request->input('start_date', date('Y-m-01')),
            'end_date' => $request->input('end_date', date('Y-m-t')),
            "annee" => $request->input('annee', date('Y')),
        ];

        foreach ($keys as $key) {
            $filters[$key] = $request->input($key);
        }
        return $filters;
    }
}
