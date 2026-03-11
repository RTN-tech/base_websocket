<?php

namespace App\Filters;

use App\Filters\Base\AbstractFilter;
use Illuminate\Database\Eloquent\Builder;

class ObjectifjournalierFilter extends AbstractFilter
{
    protected array $filterScope = [];

    protected function custom(Builder $query, array $filters): Builder
    {
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('description', 'LIKE', "%{$search}%");
            });
        }
         if (!empty($filters['date'])) {
             $query->whereDate('date', $filters['date']);
         }

        return $query;
    }
}
