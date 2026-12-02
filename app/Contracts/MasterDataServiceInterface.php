<?php

declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Support\Collection;

interface MasterDataServiceInterface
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

    public function clearCache(): void;
}

