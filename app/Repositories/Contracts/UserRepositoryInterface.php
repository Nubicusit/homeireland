<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email): ?User;

    public function getAgents(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function getPersonalSellers(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function countByRole(string $role): int;

    public function getActiveUsers(array $relations = []): Collection;
}

