<?php

namespace App\Filters;

use App\Filters\Base\AbstractFilter;
use Illuminate\Database\Eloquent\Builder;

class TypeconsommableFilter extends AbstractFilter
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
                $q->where('nom_type', 'LIKE', "%{$search}%");
            });
        }

        return $query;
    }
}

