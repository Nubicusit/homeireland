<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\MasterDataRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MasterDataRepository implements MasterDataRepositoryInterface
{
    public function getCounties(): Collection
    {
        return DB::table('ie_counties')->orderBy('name')->get();
    }

    public function getTowns(?int $countyId = null): Collection
    {
        $query = DB::table('ie_towns');
        if ($countyId !== null) {
            $query->where('county_id', $countyId);
        }
        return $query->orderBy('name')->get();
    }

    public function getVehicles(): Collection
    {
        return DB::table('type_automobiles')->orderBy('auto_name')->get();
    }

    public function getBrands(): Collection
    {
        return DB::table('brand')->orderBy('brand_name')->get();
    }

    public function getModels(?int $brandId = null): Collection
    {
        $query = DB::table('brand_model');
        if ($brandId !== null) {
            $query->where('brand_id', $brandId);
        }
        return $query->orderBy('model_name')->get();
    }

    public function getColors(): Collection
    {
        return DB::table('color')->orderBy('color_name')->get();
    }

    public function getFuelTypes(): Collection
    {
        return DB::table('fuel_type')->orderBy('fuel_name')->get();
    }

    public function getBodyTypes(): Collection
    {
        return DB::table('body_type')->orderBy('body_name')->get();
    }

    public function getVatRates(): Collection
    {
        return DB::table('vat')->orderByDesc('id')->get();
    }

    public function getFacilities(): Collection
    {
        return DB::table('facilities')->orderBy('name')->get();
    }

    public function getMainCategories(): Collection
    {
        return DB::table('main_category')->orderBy('id')->get();
    }
}

