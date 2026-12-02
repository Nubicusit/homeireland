<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Automobiles;
use App\Repositories\Contracts\AutomobileRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class AutomobileRepository extends BaseRepository implements AutomobileRepositoryInterface
{
    public function __construct(Automobiles $model)
    {
        parent::__construct($model);
    }

    public function findWithRelations(int $id): ?Automobiles
    {
        return $this->newQuery(['user', 'Automobile_images'])->find($id);
    }

    public function search(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->newQuery(['user', 'Automobile_images'])
            ->where(function ($q) {
                $q->where('status', 1)->orWhere('status', 'active');
            });

        if (!empty($filters['brand'])) {
            $query->where('brand', $filters['brand']);
        }

        if (!empty($filters['modal'])) {
            $query->where('modal', $filters['modal']);
        }

        if (!empty($filters['fuel'])) {
            $query->where('fuel', $filters['fuel']);
        }

        if (!empty($filters['body_type'])) {
            $query->where('body_type', $filters['body_type']);
        }

        if (!empty($filters['county'])) {
            $query->where('county', 'like', '%' . $filters['county'] . '%');
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', (float) $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', (float) $filters['max_price']);
        }

        return $query->orderByDesc('id')->paginate($perPage);
    }

    public function getActiveListings(int $limit = 12): Collection
    {
        return $this->newQuery(['user', 'Automobile_images'])
            ->where(function ($q) {
                $q->where('status', 1)->orWhere('status', 'active');
            })
            ->orderByDesc('id')
            ->take($limit)
            ->get();
    }

    public function countActive(): int
    {
        return $this->newQuery()
            ->where(function ($q) {
                $q->where('status', 1)->orWhere('status', 'active');
            })
            ->count();
    }
}

