<?php

namespace App\Services;

use App\Repositories\UserRepository;

class UserService extends BaseService
{
    protected $repository;
    public function __construct(UserRepository $repository)
    {
        $this->repository = $repository;
        parent::__construct($this->repository);
    }
    public function getUsers()
    {
        return $this->repository->fetchAll();
    }
}