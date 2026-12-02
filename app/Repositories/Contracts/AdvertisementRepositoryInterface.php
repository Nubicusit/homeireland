<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Adverisement;
use Illuminate\Database\Eloquent\Collection;

interface AdvertisementRepositoryInterface extends BaseRepositoryInterface
{
    public function getActiveByPlacement(string $placement): Collection;

    public function getAllActive(): Collection;

    public function findByPlacementAndPage(string $placement, string $page): Collection;
}

