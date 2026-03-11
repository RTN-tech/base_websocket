<?php

namespace App\Filters;

use App\Filters\Base\AbstractFilter;
use Illuminate\Database\Eloquent\Builder;

class GroupeFilter extends AbstractFilter
{
    protected array $filterScope = [];

    protected function custom(Builder $query, array $filters): Builder
    {

        if (!empty($filters['recherche'])) {
            $recherche = $filters['recherche'];
            $query->where(function ($q) use ($recherche) {
                $q->where('nom', 'like', "%$recherche%");
            });
        }

        return $query;
    }
}
