<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->newQuery()->where('email', $email)->first();
    }

    public function getAgents(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->newQuery()
            ->withCount(['properties', 'automobiles'])
            ->where(function ($q) {
                $q->where('role', 'agent')
                  ->orWhere('role', 'admin');
            });

        if (!empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', $s)
                  ->orWhere('email', 'like', $s)
                  ->orWhere('phone', 'like', $s);
            });
        }

        return $query->orderByDesc('id')->paginate($perPage);
    }

    public function getPersonalSellers(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->newQuery()
            ->withCount(['properties', 'automobiles'])
            ->where(function ($q) {
                $q->where('role', 'pseller')
                  ->orWhere('role', 'user');
            });

        if (!empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', $s)
                  ->orWhere('email', 'like', $s)
                  ->orWhere('phone', 'like', $s);
            });
        }

        return $query->orderByDesc('id')->paginate($perPage);
    }

    public function countByRole(string $role): int
    {
        return $this->newQuery()->where('role', $role)->count();
    }

    public function getActiveUsers(array $relations = []): Collection
    {
        return $this->newQuery($relations)->where('status', 1)->get();
    }
}

