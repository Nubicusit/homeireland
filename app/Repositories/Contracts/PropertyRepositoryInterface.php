<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Property;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PropertyRepositoryInterface extends BaseRepositoryInterface
{
    public function findById(int $id): ?Property;

    public function getBySubscriptionTier(int $tier, int $limit = 8, bool $requirePaid = false, ?int $mainCat = null, array $filters = []): Collection;

    public function search(array $filters, int $perPage = 15): LengthAwarePaginator;

    public function getNeeded(int $mainCat, array $filters = [], int $perPage = 16): LengthAwarePaginator;

    public function getSimilar(int $currentId, ?string $propertyType, int $limit = 8): Collection;

    public function countActive(): int;
}
