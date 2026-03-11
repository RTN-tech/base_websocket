<?php

namespace App\Traits;

trait HasAnneesTrait
{
    protected function getAnneesFromColumns(array $columns): array
    {
        if (empty($columns)) return [];

        $queries = [];
        foreach ($columns as $column) {
            $queries[] = $this->model->newQuery()
                ->selectRaw("YEAR($column) as annee")
                ->whereNotNull($column);
        }

        $firstQuery = array_shift($queries);
        foreach ($queries as $q) {
            $firstQuery->union($q);
        }

        return $this->model
            ->newQuery()
            ->fromSub($firstQuery, 'sub')
            ->withoutGlobalScopes()
            ->orderBy('annee', 'asc')
            ->pluck('annee')
            ->toArray();
    }

    public function getDistinctAnnees(): array
    {
        return $this->model
            ->select('annee')
            ->distinct()
            ->orderBy('annee', 'asc')
            ->pluck('annee')
            ->toArray();
    }
}