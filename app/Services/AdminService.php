<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Adverisement;
use App\Constants\Role;
use App\Contracts\AdminDashboardServiceInterface;
use App\Contracts\AdminServiceInterface;
use App\Contracts\CacheServiceInterface;
use App\Models\Ads;
use App\Models\Automobiles;
use App\Models\MainCategory;
use App\Models\Order;
use App\Models\Property;
use App\Models\PropertyEnquiry;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminService implements AdminServiceInterface, AdminDashboardServiceInterface
{
    protected CacheServiceInterface $cache;

    public function __construct(?CacheServiceInterface $cache = null)
    {
        $this->cache = $cache ?? app(CacheServiceInterface::class);
    }

    /**
     * Get aggregated KPI metrics for properties, automobiles, and agents in single optimized queries.
     */
    public function getDashboardMetrics(): array
    {
        return $this->cache->remember('admin:dashboard:stats', CacheService::TTL_SHORT, function () {
            $propStats = Schema::hasTable('properties')
                ? Property::query()
                    ->selectRaw('
                        count(*) as total,
                        coalesce(sum(case when subcription_type = 2 then 1 else 0 end), 0) as standard_count,
                        coalesce(sum(case when subcription_type = 1 then 1 else 0 end), 0) as featured_count,
                        coalesce(sum(case when subcription_type in (3, 4, 5) then 1 else 0 end), 0) as agent_count,
                        coalesce(sum(case when payment_status = 2 then 1 else 0 end), 0) as expired_count
                    ')
                    ->first()
                : null;

        $autoStats = Schema::hasTable('automobiles')
            ? Automobiles::query()
                ->selectRaw('
                    count(*) as total,
                    coalesce(sum(case when subcription_type = 2 then 1 else 0 end), 0) as standard_count,
                    coalesce(sum(case when subcription_type = 1 then 1 else 0 end), 0) as featured_count,
                    coalesce(sum(case when subcription_type in (3, 4, 5) then 1 else 0 end), 0) as agent_count,
                    coalesce(sum(case when payment_status = 2 then 1 else 0 end), 0) as expired_count
                ')
                ->first()
            : null;

        $userStats = Schema::hasTable('users')
            ? User::query()
                ->selectRaw('
                    count(*) as total,
                    coalesce(sum(case when role = ? then 1 else 0 end), 0) as agent_count,
                    coalesce(sum(case when role = ? then 1 else 0 end), 0) as seller_count
                ', [Role::AGENT, Role::SELLER])
                ->first()
            : null;

        $prop = [
            'propertycount_all'        => (int) ($propStats->total ?? 0),
            'property_standard_count'  => (int) ($propStats->standard_count ?? 0),
            'property_featured_count'  => (int) ($propStats->featured_count ?? 0),
            'property_agent_count'     => (int) ($propStats->agent_count ?? 0),
            'property_expired_count'   => (int) ($propStats->expired_count ?? 0),
            'autocount_all'            => (int) ($autoStats->total ?? 0),
            'auto_standard_count'      => (int) ($autoStats->standard_count ?? 0),
            'auto_featured_count'      => (int) ($autoStats->featured_count ?? 0),
            'auto_agent_count'         => (int) ($autoStats->agent_count ?? 0),
            'auto_expired_count'       => (int) ($autoStats->expired_count ?? 0),
            'agent_count'              => (int) ($userStats->agent_count ?? 0),
            'user_count'               => (int) ($userStats->seller_count ?? 0),
            'agentcount_all'           => (int) ($userStats->agent_count ?? 0),
            'sellercount_all'          => (int) ($userStats->seller_count ?? 0),
        ];

        return [
            'prop'            => $prop,
            'automobilecount' => (int) ($autoStats->total ?? 0),
            'agentcount'      => (int) ($userStats->total ?? 0),
        ];
        });
    }

    /**
     * Get paginated properties with eager loaded relations (User, category) to eliminate N+1 queries.
     */
    public function getProperties(Request $request, int $perPage = 30): array
    {
        $query = Property::query()->with(['User', 'category'])
            ->where(fn ($query) => $query->where('user_id', '!=', 0)->orWhereNull('user_id'));

        if ($request->filled('type')) {
            $query->where('subcription_type', $request->input('type'));
        }

        if ($request->has('status') && $request->input('status') !== null && $request->input('status') !== '') {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('main_cat')) {
            $query->where('main_cat', $request->input('main_cat'));
        }

        $query->orderBy('created_at', 'desc');
        $properties = $query->paginate($perPage);

        $main_catagory = Schema::hasTable('main_category')
            ? MainCategory::all()
            : (Schema::hasTable('main_category') ? DB::table('main_category')->get() : collect());

        return [
            'properties'    => $properties,
            'main_catagory' => $main_catagory,
        ];
    }

    /**
     * Get paginated automobiles with eager loaded relations (user, Automobile_images) to eliminate N+1 queries.
     */
    public function getAutomobiles(Request $request, int $perPage = 20): LengthAwarePaginator
    {
        $query = Automobiles::query()->with(['user', 'Automobile_images']);

        if ($request->has('status') && $request->input('status') !== null && $request->input('status') !== '') {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('vehicle')) {
            $vehicleId = $request->input('vehicle');
            $typeRow = DB::table('type_automobiles')->where('id', $vehicleId)->first();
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

        $query->orderBy('id', 'desc');
        return $query->paginate($perPage);
    }

    /**
     * Get paginated agents / sellers with eager loaded listing counts (properties_count, automobiles_count)
     * eliminating 40 N+1 queries per request.
     */
    public function getAgents(Request $request, int $perPage = 20): LengthAwarePaginator
    {
        $query = User::query()->withCount(['properties', 'automobiles']);

        if ($request->filled('u') || $request->input('role') === 'user' || $request->input('role') === 'pseller') {
            $query->where('role', 'pseller');
        } else {
            $query->where('role', 'agent');
        }

        if ($request->filled('keyword')) {
            $keyword = trim((string) $request->input('keyword'));
            $query->where(function ($q) use ($keyword) {
                $q->orWhere('name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%")
                  ->orWhere('phone', 'like', "%{$keyword}%")
                  ->orWhere('address', 'like', "%{$keyword}%");
            });

            if ($query->count() === 0) {
                session()->flash('error', 'No items found.');
            }
        }

        $query->orderBy('id', 'desc');
        return $query->paginate($perPage);
    }

    /**
     * Get paginated orders / payment history with eager relations.
     */
    public function getPaymentHistory(Request $request, int $perPage = 20): LengthAwarePaginator
    {
        $query = Order::query()
            ->select('orders.*', 'users.name as user_name', 'users.email as user_email', 'users.phone as user_phone', 'users.address as user_address')
            ->leftJoin('users', 'orders.customer_id', '=', 'users.id')
            ->where('orders.payment_status', 1);

        if ($request->filled('order_id')) {
            $query->where('orders.unique_id', $request->input('order_id'));
        }

        if ($request->filled('category')) {
            $query->where('orders.category', $request->input('category'));
        }

        if ($request->filled('keyword')) {
            $keyword = trim((string) $request->input('keyword'));
            $query->where(function ($q) use ($keyword) {
                $q->orWhere('users.name', 'like', "%{$keyword}%")
                  ->orWhere('users.email', 'like', "%{$keyword}%")
                  ->orWhere('users.phone', 'like', "%{$keyword}%")
                  ->orWhere('users.address', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('fdate') && $request->filled('tdate')) {
            $startDate = Carbon::parse($request->input('fdate'))->startOfDay();
            $endDate = Carbon::parse($request->input('tdate'))->endOfDay();
            $query->whereBetween('orders.created_at', [$startDate, $endDate]);
        }

        $query->orderBy('orders.id', 'desc');
        return $query->paginate($perPage);
    }

    /**
     * Get paginated property enquiries.
     */
    public function getPropertyEnquiries(Request $request, int $perPage = 20): LengthAwarePaginator
    {
        $query = PropertyEnquiry::query();

        if ($request->filled('keyword')) {
            $keyword = trim((string) $request->input('keyword'));
            $query->where(function ($q) use ($keyword) {
                $q->orWhere('name', 'like', "%{$keyword}%")
                  ->orWhere('phone', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%")
                  ->orWhere('message', 'like', "%{$keyword}%");
            });
        }

        $query->latest();
        return $query->paginate($perPage);
    }

    /**
     * Get ads listing with optimized lightweight user list.
     */
    public function getAds(Request $request, int $perPage = 20): array
    {
        $adTable = Adverisement::tableName();

        $query = DB::table('ads')
            ->select('ads.*', "{$adTable}.page_name", "{$adTable}.position", 'ads.id as id', 'ads.status as status')
            ->join($adTable, 'ads.ad_id', '=', "{$adTable}.id");

        if ($request->filled('page_name') && $request->input('page_name') !== 'all') {
            $query->where("{$adTable}.page_name", $request->input('page_name'));
        }

        $query->orderBy('ads.id', 'desc');
        $advertisement = $query->paginate($perPage);

        // Fetch only id and name for active users to prevent memory bloat and reduce DOM payload
        $users = User::where('status', 1)->select('id', 'name')->get();
        $advertisement1 = DB::table($adTable)->where('status', 1)->get();
        $a = DB::table($adTable)->distinct()->pluck('page_name', 'id')->toArray();

        return [
            'Advertisement'  => $advertisement,
            'users'          => $users,
            'Advertisement1' => $advertisement1,
            'a'              => $a,
        ];
    }
}
