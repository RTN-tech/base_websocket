<?php

namespace App\Utils;

use Illuminate\Http\Request;

class PttExtractFiltre extends ExtractFiltre
{
    public static function extractFilter(Request $request, array $keys = [])
    {
        $baseFilters = parent::extractFilter($request);

        $baseFilters['current_page'] = $request->input('page_ptba', 1);
        $baseFilters['search'] = $request->input('search_ptba', '');
        $pttFilters = [
            'ptbaId' => $request->input('ptbaId'),
            'id' => $request->input('id'),
        ];
        $pttFilters = array_filter($pttFilters);

        return array_merge($baseFilters, $pttFilters);
    }

    public static function extractFilterPtt(Request $request, array $keys = [])
    {
        $baseFilters = parent::extractFilter($request);

        $baseFilters['current_page'] = $request->input('page_ptt', 1);
        $baseFilters['search'] = $request->input('search_ptt', '');
        $pttFilters = [
            'ptba_id' => $request->input('ptba_id'),
        ];
        $pttFilters = array_filter($pttFilters);

        return array_merge($baseFilters, $pttFilters);
    }

    public static function extractFilterPtm(Request $request)
    {
        $baseFilters = parent::extractFilter($request);

        $baseFilters['current_page'] = $request->input('page_ptm', 1);
        $baseFilters['search'] = $request->input('search_ptm', '');
        $pttFilters = [
            'ptba_id' => $request->input('ptba_id'),
            'ptt_id' => $request->input('ptt_id'),
        ];
        $pttFilters = array_filter($pttFilters);

        return array_merge($baseFilters, $pttFilters);
    }

    public static function extractFilterResource(Request $request)
    {
        $baseFilters = parent::extractFilter($request);
        unset($baseFilters['per_page']);
        $pttFilters = [
            'annee' => $request->input('annee', date('Y')),
            'search_all' => true
        ];

        $pttFilters = array_filter($pttFilters);
        return array_merge($baseFilters, $pttFilters);
    }
}