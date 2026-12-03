<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Adverisement;
use App\Repositories\Contracts\AdvertisementRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class AdvertisementRepository extends BaseRepository implements AdvertisementRepositoryInterface
{
    public function __construct(Adverisement $model)
    {
        parent::__construct($model);
    }

    public function getActiveByPlacement(string $placement): Collection
    {
        return $this->newQuery()
            ->where('position', $placement)
            ->where('status', 1)
            ->get();
    }

    public function getAllActive(): Collection
    {
        return $this->newQuery()
            ->where('status', 1)
            ->get();
    }

    public function findByPlacementAndPage(string $placement, string $page): Collection
    {
        return $this->newQuery()
            ->where('position', $placement)
            ->where('page_name', $page)
            ->where('status', 1)
            ->get();
    }
}

