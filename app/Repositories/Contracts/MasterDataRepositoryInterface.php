<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;

interface MasterDataRepositoryInterface
{
    public function getCounties(): Collection;

    public function getTowns(?int $countyId = null): Collection;

    public function getVehicles(): Collection;

    public function getBrands(): Collection;

    public function getModels(?int $brandId = null): Collection;

    public function getColors(): Collection;

    public function getFuelTypes(): Collection;

    public function getBodyTypes(): Collection;

    public function getVatRates(): Collection;

    public function getFacilities(): Collection;

    public function getMainCategories(): Collection;
}

