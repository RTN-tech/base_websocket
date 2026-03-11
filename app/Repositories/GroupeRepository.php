<?php

namespace App\Repositories;

use App\Models\Groupe;

class GroupeRepository extends BaseRepository
{
    public function __construct(Groupe $model)
    {
        parent::__construct($model);
    }

    protected ?string $filterClass = \App\Filters\GroupeFilter::class;

    public function getData(array $filters = [])
    {
        return $this->fetchData(
            relations: ['createur', 'users'],
            filters: $filters,
            customQuery: function ($query) use ($filters) {
                if ($this->filterClass) {
                    (new $this->filterClass())->apply($query, $filters);
                }
            }
        );
    }
}
