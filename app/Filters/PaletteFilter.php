<?php

namespace App\Filters;

use App\Filters\Base\AbstractFilter;
use Illuminate\Database\Eloquent\Builder;

class PaletteFilter extends AbstractFilter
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
                $q->where('numero_palette', 'LIKE', "%{$search}%");
            });
        }
        if (!empty($filters['date_enregistrement'])) {
            $query->whereDate('date_enregistrement', $filters['date_enregistrement']);
        }

        return $query;
    }
}

