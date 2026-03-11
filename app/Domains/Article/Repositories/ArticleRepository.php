<?php

namespace App\Domains\Article\Repositories;

use App\Domains\Article\Models\Article;
use App\Repositories\BaseRepository;

class ArticleRepository extends BaseRepository
{
    public function __construct(Article $model)
    {
        parent::__construct($model);
    }
}