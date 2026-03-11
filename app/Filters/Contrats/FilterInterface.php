<?php

namespace App\Filters\Contrats;
use Illuminate\Database\Eloquent\Builder;

interface FilterInterface
{
    public function apply(Builder $query, array $filters): Builder;
}
