<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Automobiles;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface AutomobileRepositoryInterface extends BaseRepositoryInterface
{
    public function findWithRelations(int $id): ?Automobiles;

    public function search(array $filters, int $perPage = 15): LengthAwarePaginator;

    public function getActiveListings(int $limit = 12): Collection;

    public function countActive(): int;
}

