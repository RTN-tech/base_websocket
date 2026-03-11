<?php

namespace App\Filters;

use App\Filters\Base\AbstractFilter;
use Illuminate\Database\Eloquent\Builder;

class EmpotageFilter extends AbstractFilter
{
    protected array $filterScope = [
        // 'scopeName' => 'clé dans le filtre',
        // Ex: 'byStatus' => 'status'
    ];

    protected function custom(Builder $query, array $filters): Builder
    {
        // Filtre par recherche
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('numero_cale', 'LIKE', "%{$search}%")
                    ->orwhere('numero_rayan', 'LIKE', "%{$search}%")
                    ->orWhereHas('palettes', function ($q2) use ($search) {
                        $q2->where('numero_palette', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('bateau', function ($q2) use ($search) {
                        $q2->where('nom_bateau', 'LIKE', "%{$search}%");
                    })
                ;
            });
        }

        return $query;
    }
}

