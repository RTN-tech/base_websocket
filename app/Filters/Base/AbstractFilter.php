<?php

namespace App\Filters\Base;

use App\Filters\Contrats\FilterInterface;
use Illuminate\Database\Eloquent\Builder;

abstract class AbstractFilter implements FilterInterface
{
    /**
     * Scopes automatiques basés sur mapping (optionnel)
     */
    protected array $filterScope = [];

    public function apply(Builder $query, array $filters): Builder
    {
        // Scopes dynamiques automatiques
        foreach ($this->filterScope as $scope => $key) {
            if (isset($filters[$key]) && !empty($filters[$key])) {
                $query->{$scope}($filters[$key]);
            }
        }

        // Logique spécifique en plus
        return $this->custom($query, $filters);
    }

    // À implémenter si besoin
    protected function custom(Builder $query, array $filters): Builder
    {
        return $query;
    }
}

