<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\AutomobileServiceInterface;
use App\Models\Automobiles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AutomobileService implements AutomobileServiceInterface
{
    public function getFeaturedAutomobiles(int $limit = 4)
    {
        if (! Schema::hasTable('automobiles')) {
            return collect();
        }

        return Automobiles::query()
            ->with(['User', 'Automobile_images'])
            ->where('status', 1)
            ->orderByDesc('id')
            ->take($limit)
            ->get();
    }

    public function getFilterDropdowns(): array
    {
        return [
            0 => Schema::hasTable('type_automobiles') ? DB::table('type_automobiles')->where('status', 1)->get() : collect(),
            1 => Schema::hasTable('brand_model') ? DB::table('brand_model')->where('status', 1)->get() : collect(),
            2 => Schema::hasTable('brand') ? DB::table('brand')->where('status', 1)->get() : collect(),
            3 => Schema::hasTable('fuel_type') ? DB::table('fuel_type')->where('status', 1)->get() : collect(),
            4 => Schema::hasTable('color') ? DB::table('color')->where('status', 1)->get() : collect(),
            5 => Schema::hasTable('body_type') ? DB::table('body_type')->where('status', 1)->get() : collect(),
            6 => Schema::hasTable('ie_counties') ? DB::table('ie_counties')->where('status', 1)->get() : collect(),
        ];
    }

    public function searchAutomobiles(Request $request)
    {
        $query = Automobiles::query()
            ->with(['User', 'Automobile_images'])
            ->where('status', 1);

        if ($request->filled('vehicle')) {
            $typeRow = DB::table('type_automobiles')->where('id', $request->input('vehicle'))->first();
            if ($typeRow) {
                $query->where('aname', $typeRow->auto_name);
            }
        }

        if ($request->filled('county')) {
            $query->where('county', 'like', '%' . $request->input('county') . '%');
        }

        if ($request->filled('brand')) {
            $brandRow = DB::table('brand')->where('id', $request->input('brand'))->first();
            if ($brandRow) {
                $query->where('brand', $brandRow->brand_name);
            }
        }

        if ($request->filled('modal')) {
            $modelRow = DB::table('brand_model')->where('id', $request->input('modal'))->first();
            if ($modelRow) {
                $query->where('model', $modelRow->model_name);
            }
        }

        if ($request->filled('search_type')) {
            $type = (int) $request->input('search_type');
            if (in_array($type, [1, 2, 3, 4, 5], true)) {
                $query->where('subcription_type', $type);
            }
        }

        return $query->orderByDesc('id')->paginate(30)->withQueryString();
    }

    public function getAutomobileDetail(int $id)
    {
        $automobile = Automobiles::query()
            ->with(['User', 'Automobile_images'])
            ->find($id);

        if ($automobile) {
            $automobile->increment('view_count');
        }

        return $automobile;
    }

    public function getBrandModels(int $brandId)
    {
        return Schema::hasTable('brand_model')
            ? DB::table('brand_model')->where('brand_id', $brandId)->where('status', 1)->get()
            : collect();
    }
}
