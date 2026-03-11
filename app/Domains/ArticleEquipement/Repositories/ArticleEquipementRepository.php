<?php

namespace App\Domains\ArticleEquipement\Repositories;

use App\Domains\ArticleEquipement\Models\ArticleEquipement;
use App\Repositories\BaseRepository;

class ArticleEquipementRepository extends BaseRepository
{
    public function __construct(ArticleEquipement $model)
    {
        parent::__construct($model);
    }

}