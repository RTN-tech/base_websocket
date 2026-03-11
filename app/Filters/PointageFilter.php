<?php

namespace App\Filters;

use App\Filters\Base\AbstractFilter;
use Illuminate\Database\Eloquent\Builder;

class PointageFilter extends AbstractFilter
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
                $q->where('numero_vehicule', 'LIKE', "%{$search}%")
                    ->orwhere('lieu_recolte', 'LIKE', "%{$search}%")
                    ->orwhere('lieu_pointage', 'LIKE', "%{$search}%")
                    ->orwhere('status', 'LIKE', "%{$search}%")
                    ->orWhereHas('producteur', function ($q2) use ($search) {
                        $q2->where('nom_producteur', 'LIKE', "%{$search}%")
                            ->orwhere('prenom_producteur', 'LIKE', "%{$search}%");
                    });;
            });
        }

        return $query;
    }
}