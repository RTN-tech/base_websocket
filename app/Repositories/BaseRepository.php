<?php

namespace App\Repositories;


use App\Interfaces\CrudInterface;
use App\Utils\BaseQueryTemplate;
use Illuminate\Database\Eloquent\Model;

class BaseRepository implements CrudInterface
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model =$model;
    }

    public function fetchData(array $relations = [], array $filters = [], array $scopes = [], string $value = 'id', string $label = '', ?callable $customQuery = null) {
        $query = $this->model->newQuery();
        // si existe des relations
        if (!empty($relations)) {
            $query->with($relations);
        }

        $query = BaseQueryTemplate::apply($query, $filters, $scopes);
        // si il y a subrequette
        if ($customQuery) {
            $customQuery($query, $filters);
        }
        // si il y des pagination alors en retour le le pagination
        if (isset($filters['per_page']) && $filters['per_page']) {
            return $query->paginate($filters['per_page'], ['*'], 'page', $filters['current_page']);
        }

        $results = $query->get();
        if ($label) {
            $results = $results->map(function ($item) use ($value, $label) {
                return method_exists($item, 'toValueTextArray')
                    ? $item->toValueTextArray($value, $label)
                    : $item;
            });
        }
        return $results;
    }

    /**
     * @param array $data
     * @return mixed
     */
    public function fetchAll(array $data = [], string $value= "id", string $label= ''): mixed
    {
        $query = $this->model->newQuery();
        $perPage = $data['per_page'] ?? null;
        $current_page = $data['current_page'] ?? null;

        if ($perPage){
            return $query->paginate($perPage, ['*'], 'page', $current_page) ;
        }else{
            $results = $query->get();

            return $results->map(function ($item) use ($value, $label) {
                return method_exists($item, 'toValueTextArray')
                    ? $item->toValueTextArray($value, $label) : $item;
            });
        }
    }

    /**
     * Récupère tous les enregistrements avec les relations enfants spécifiées.
     *
     * @param array $relations
     * @param array $data
     * @param string $value
     * @param string $label
     * @return mixed
     */
    public function fetchAllWithRelations(array $relations = [], array $data = [], string $value = "id", string $label = ''): mixed
    {
        $query = $this->model->newQuery();

        if (!empty($relations)) {
            $query->with($relations);
        }

        $query->orderBy($value, 'desc');

        $perPage = $data['per_page'] ?? null;
        $current_page = $data['current_page'] ?? null;

        if ($perPage) {
            return $query->paginate($perPage, ['*'], 'page', $current_page);
        } else {
            $results = $query->get();

            return $results->map(function ($item) use ($value, $label) {
                return method_exists($item, 'toValueTextArray')
                    ? $item->toValueTextArray($value, $label)
                    : $item;
            });
        }
    }
    /**
     * @param $model
     * @param array $data
     * @return mixed
     */
    public function update($model, array $data): bool
    {
        return $model->update($data);
    }

    /**
     * @param array $data
     * @return mixed
     */
    public function create(array $data): mixed
    {
        return $this->model->create($data);
    }

    public function insert(array $data){

        return $this->model->insert($data);
    }

    /**
     * @param $model
     * @return mixed
     */
    public function delete($model): mixed
    {
        return $model->delete();
    }

    /**
     * @param $model
     * @return mixed
     */
    public function find($model): mixed
    {
        return $this->model->find($model);
    }

}
