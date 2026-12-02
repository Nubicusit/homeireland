<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{
    /**
     * Get all records with optional relations.
     *
     * @param array<string> $columns
     * @param array<string> $relations
     */
    public function all(array $columns = ['*'], array $relations = []): Collection;

    /**
     * Find a record by its primary key.
     *
     * @param array<string> $relations
     */
    public function find(int $id, array $relations = []): ?Model;

    /**
     * Find a record or throw ModelNotFoundException.
     *
     * @param array<string> $relations
     */
    public function findOrFail(int $id, array $relations = []): Model;

    /**
     * Create a new model record.
     *
     * @param array<string, mixed> $attributes
     */
    public function create(array $attributes): Model;

    /**
     * Update an existing record.
     *
     * @param array<string, mixed> $attributes
     */
    public function update(int $id, array $attributes): bool;

    /**
     * Delete a record by ID.
     */
    public function delete(int $id): bool;

    /**
     * Paginate records with eager-loaded relations to prevent N+1 queries.
     *
     * @param array<string> $columns
     * @param array<string> $relations
     */
    public function paginate(int $perPage = 15, array $columns = ['*'], array $relations = []): LengthAwarePaginator;

    /**
     * Find records matching key-value criteria with eager loading.
     *
     * @param array<string, mixed> $criteria
     * @param array<string> $relations
     */
    public function findWhere(array $criteria, array $relations = []): Collection;

    /**
     * Count records matching criteria.
     *
     * @param array<string, mixed> $criteria
     */
    public function count(array $criteria = []): int;
}

