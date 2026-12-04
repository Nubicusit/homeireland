<?php

declare(strict_types=1);

namespace App\Services;

use App\Constants\Role;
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

        $columns = Schema::getColumnListing('automobiles');
        if ($request->filled('vehicle')) {
            $typeRow = DB::table('type_automobiles')->where('id', $request->input('vehicle'))->first();
            if ($typeRow) {
                if (in_array('aname', $columns, true)) {
                    $query->where(function ($query) use ($typeRow) {
                        $query->where('aname', $typeRow->auto_name)
                            ->orWhere(fn ($legacy) => $legacy->whereNull('aname')->where('main_cat', $typeRow->id));
                    });
                } else {
                    $query->where('main_cat', $typeRow->id);
                }
            }
        }

        if ($request->filled('county')) {
            $query->where('county', 'like', '%' . $request->input('county') . '%');
        }

        if ($request->filled('brand')) {
            $brandRow = DB::table('brand')->where('id', $request->input('brand'))->first();
            if ($brandRow) {
                $query->whereIn('brand', [$brandRow->brand_name, (string) $brandRow->id]);
            }
        }

        if ($request->filled('modal')) {
            $modelRow = DB::table('brand_model')->where('id', $request->input('modal'))->first();
            if ($modelRow) {
                if (in_array('modal', $columns, true)) {
                    $query->where(fn ($query) => $query->where('modal', $modelRow->id)->orWhere('version', $modelRow->model_name));
                } else {
                    $query->where(in_array('model', $columns, true) ? 'model' : 'version', $modelRow->model_name);
                }
            }
        }

        if ($request->integer('year') > 0) {
            $query->where('year', (string) $request->integer('year'));
        }

        $listingType = $request->integer('main_name');
        if (in_array($listingType, [1, 2, 3], true)) {
            $query->where('type', $listingType);
        } elseif (in_array($listingType, [4, 5], true)) {
            $query->whereIn('type', [4, 5]);
        }

        $sellerRole = match ($request->query('seller_type')) {
            'private' => Role::SELLER,
            'dealer' => Role::AGENT,
            default => $request->query('search_type') === 'dealers' ? Role::AGENT : null,
        };
        if ($sellerRole !== null) {
            $query->whereHas('user', fn ($user) => $user->where('role', $sellerRole));
        }

        if ($request->filled('search_type')) {
            $type = (int) $request->input('search_type');
            if ($type === 3) {
                $query->whereIn('subcription_type', [3, 4, 5]);
            } elseif (in_array($type, [1, 2, 4, 5], true)) {
                $query->where('subcription_type', $type);
            }
        }

        return $query->orderByDesc('id')->paginate(30)->withQueryString();
    }

    public function getAutomobileDetail(int $id)
    {
        $automobile = Automobiles::query()
            ->with(['User', 'Automobile_images'])
            ->where('status', 1)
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
