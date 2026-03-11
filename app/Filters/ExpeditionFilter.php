<?php

namespace App\Filters;

use App\Filters\Base\AbstractFilter;
use Illuminate\Database\Eloquent\Builder;

class ExpeditionFilter extends AbstractFilter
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
            $query->where(function ($q) use ($search) {
                $q->where('destination', 'LIKE', "%{$search}%")
                    ->orWhereHas('vehicule', function ($q2) use ($search) {
                        $q2->where('numero_matricule', 'LIKE', "%{$search}%");
                    })->orWhereHas('palettes', function ($q2) use ($search) {
                        $q2->where('numero_palette', 'LIKE', "%{$search}%");
                    })
                ;
            });
        }

        // Filtre spécifique par date
        if (!empty($filters['date_heure_depart_station'])) {
            $query->whereDate('date_heure_depart_station', $filters['date_heure_depart_station']);
        }
        // Filtre spécifique par date
        if (!empty($filters['date_heure_arrivee_port'])) {
            $query->whereDate('date_heure_arrivee_port', $filters['date_heure_arrivee_port']);
        }
        // Filtre spécifique par date
        if (!empty($filters['date_shift'])) {
            $query->whereDate('date_shift', $filters['date_shift']);
        }
        // Filtre spécifique par date
        if (!empty($filters['shift'])) {
            $query->where('heure_travail_id', $filters['shift']);
        }
        // Filtre spécifique par date
        if (!empty($filters['vehicule'])) {
            $query->where('vehicule_id', $filters['vehicule']);
        }


        return $query;
    }
}

