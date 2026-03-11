<?php

namespace App\Services;

use App\Repositories\GroupeRepository;

class GroupeService extends BaseService
{
    public function __construct(GroupeRepository $repository)
    {
        parent::__construct($repository);
    }

    protected function initializeFilters(): void
    {
        $this->setFilterValue('id')->setFilterLabel('nom');
    }

    public function fetchData(array $filters)
    {
        return $this->repository->getData($filters);
    }

    public function create(array $validated): array
    {
        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $users = $validated['users'] ?? [];
            unset($validated['users']);

            $groupe = $this->repository->create($validated);
            
            if (!empty($users)) {
                $groupe->users()->sync($users);
            }

            \Illuminate\Support\Facades\DB::commit();
            return $this->successResponse('Groupe créé avec succès', $groupe);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return $this->errorResponse('Erreur lors de la création du groupe', $e);
        }
    }

    public function update($model, array $validated): array
    {
        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $users = $validated['users'] ?? [];
            unset($validated['users']);

            $this->repository->update($model, $validated);
            
            $model->users()->sync($users);

            \Illuminate\Support\Facades\DB::commit();
            return $this->successResponse('Groupe mis à jour avec succès', $model);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return $this->errorResponse('Erreur lors de la mise à jour du groupe', $e);
        }
    }
}
