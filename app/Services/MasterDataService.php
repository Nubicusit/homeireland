<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\CacheServiceInterface;
use App\Contracts\MasterDataServiceInterface;
use App\Repositories\Contracts\MasterDataRepositoryInterface;
use Illuminate\Support\Collection;

class MasterDataService implements MasterDataServiceInterface
{
    protected MasterDataRepositoryInterface $repository;
    protected CacheServiceInterface $cache;

    public function __construct(
        MasterDataRepositoryInterface $repository,
        CacheServiceInterface $cache
    ) {
        $this->repository = $repository;
        $this->cache = $cache;
    }

    public function getCounties(): Collection
    {
        return $this->cache->remember('master:counties', CacheService::TTL_LONG, fn () => $this->repository->getCounties());
    }

    public function getTowns(?int $countyId = null): Collection
    {
        $key = 'master:towns:' . ($countyId ?? 'all');
        return $this->cache->remember($key, CacheService::TTL_LONG, fn () => $this->repository->getTowns($countyId));
    }

    public function getVehicles(): Collection
    {
        return $this->cache->remember('master:vehicles', CacheService::TTL_LONG, fn () => $this->repository->getVehicles());
    }

    public function getBrands(): Collection
    {
        return $this->cache->remember('master:brands', CacheService::TTL_LONG, fn () => $this->repository->getBrands());
    }

    public function getModels(?int $brandId = null): Collection
    {
        $key = 'master:models:' . ($brandId ?? 'all');
        return $this->cache->remember($key, CacheService::TTL_LONG, fn () => $this->repository->getModels($brandId));
    }

    public function getColors(): Collection
    {
        return $this->cache->remember('master:colors', CacheService::TTL_LONG, fn () => $this->repository->getColors());
    }

    public function getFuelTypes(): Collection
    {
        return $this->cache->remember('master:fuels', CacheService::TTL_LONG, fn () => $this->repository->getFuelTypes());
    }

    public function getBodyTypes(): Collection
    {
        return $this->cache->remember('master:body_types', CacheService::TTL_LONG, fn () => $this->repository->getBodyTypes());
    }

    public function getVatRates(): Collection
    {
        return $this->cache->remember('master:vat', CacheService::TTL_LONG, fn () => $this->repository->getVatRates());
    }

    public function getFacilities(): Collection
    {
        return $this->cache->remember('master:facilities', CacheService::TTL_LONG, fn () => $this->repository->getFacilities());
    }

    public function getMainCategories(): Collection
    {
        return $this->cache->remember('master:main_categories', CacheService::TTL_LONG, fn () => $this->repository->getMainCategories());
    }

    public function clearCache(): void
    {
        $this->cache->flushMasterData();
    }
}

