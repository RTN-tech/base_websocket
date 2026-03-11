<?php

namespace App\Filters;

use App\Filters\Base\AbstractFilter;
use Illuminate\Database\Eloquent\Builder;

class MouvementStockFilter extends AbstractFilter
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
                $q->where('reference_document', 'LIKE', "%{$search}%")
                    ->orWhereHas('typeconsommable', function ($q2) use ($search) {
                        $q2->where('nom_type', 'LIKE', "%{$search}%");
                    });
            });
        }
        if (!empty($filters['type_mouvement'])) {
            $search = $filters['type_mouvement'];
            $query->where(function($q) use ($search) {
                $q->where('type_mouvement', 'LIKE', "%{$search}%");
            });
        }

        return $query;
    }
}

