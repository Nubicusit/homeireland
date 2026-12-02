<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\BaseRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements BaseRepositoryInterface
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * Get a fresh query builder instance with optional relations.
     *
     * @param array<string> $relations
     */
    protected function newQuery(array $relations = []): Builder
    {
        $query = $this->model->newQuery();

        if (!empty($relations)) {
            $query->with($relations);
        }

        return $query;
    }

    public function all(array $columns = ['*'], array $relations = []): Collection
    {
        return $this->newQuery($relations)->get($columns);
    }

    public function find(int $id, array $relations = []): ?Model
    {
        return $this->newQuery($relations)->find($id);
    }

    public function findOrFail(int $id, array $relations = []): Model
    {
        return $this->newQuery($relations)->findOrFail($id);
    }

    public function create(array $attributes): Model
    {
        return $this->model->create($attributes);
    }

    public function update(int $id, array $attributes): bool
    {
        $record = $this->find($id);
        if (!$record) {
            return false;
        }

        return $record->update($attributes);
    }

    public function delete(int $id): bool
    {
        $record = $this->find($id);
        if (!$record) {
            return false;
        }

        return (bool) $record->delete();
    }

    public function paginate(int $perPage = 15, array $columns = ['*'], array $relations = []): LengthAwarePaginator
    {
        return $this->newQuery($relations)->orderByDesc($this->model->getKeyName())->paginate($perPage, $columns);
    }

    public function findWhere(array $criteria, array $relations = []): Collection
    {
        $query = $this->newQuery($relations);

        foreach ($criteria as $field => $value) {
            if (is_array($value)) {
                $query->whereIn($field, $value);
            } else {
                $query->where($field, $value);
            }
        }

        return $query->get();
    }

    public function count(array $criteria = []): int
    {
        $query = $this->newQuery();

        foreach ($criteria as $field => $value) {
            if (is_array($value)) {
                $query->whereIn($field, $value);
            } else {
                $query->where($field, $value);
            }
        }

        return $query->count();
    }
}

