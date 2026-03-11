<?php

namespace App\Domains\ArticleEquipement\Services;

use App\Domains\ArticleEquipement\Repositories\ArticleEquipementRepository;
use App\Services\BaseService;

class ArticleEquipementService extends BaseService
{
    protected $repository;

    public function __construct(ArticleEquipementRepository $repository)
    {
        $this->repository = $repository;
        parent::__construct($repository);
    }
}