<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\AdvertisementServiceInterface;
use App\Contracts\CacheServiceInterface;
use App\Models\Adverisement;
use App\Models\Ads;
use App\Models\Banner;
use Illuminate\Support\Facades\Schema;

class AdvertisementService implements AdvertisementServiceInterface
{
    protected ?CacheServiceInterface $cache;

    public function __construct(?CacheServiceInterface $cache = null)
    {
        $this->cache = $cache ?? app(CacheServiceInterface::class);
    }

    public function getBanners(string $page = 'property')
    {
        if (! Schema::hasTable('banners')) {
            return collect();
        }

        return $this->cache->remember('banners:' . $this->cache->get('ads:version', '0') . ':' . $page, CacheService::TTL_MEDIUM, function () use ($page) {
            return Banner::query()
                ->where('status', 'active')
                ->where('page', $page)
                ->orderByRaw('COALESCE(sort_order, 0) + 0')
                ->orderBy('id')
                ->get();
        });
    }

    public function getAdsByTier(int $startId = 1, int $endId = 3): array
    {
        if (! Schema::hasTable('ads')) {
            return [];
        }

        $version = $this->cache->get('ads:version', '0');
        $cacheKey = "ads:tier:{$version}:{$startId}:{$endId}";
        return $this->cache->remember($cacheKey, CacheService::TTL_SHORT, function () use ($startId, $endId) {
            $ads = [];
            for ($i = $startId; $i <= $endId; $i++) {
                $adSubscription = Schema::hasTable(Adverisement::tableName())
                    ? Adverisement::where('status', 1)->where('id', $i)->first()
                    : null;

                $hasPayment = $adSubscription ? (int) $adSubscription->payment_status === 1 : false;

                $query = Ads::query()
                    ->where('ad_id', $i)
                    ->where('status', '1');

                if ($hasPayment) {
                    $query->where('payment_status', '1');
                }

                $ads[$i] = $query->orderByDesc('id')->get();
            }

            return $ads;
        });
    }

    public function getPageAds(string $page): array
    {
        if (! Schema::hasTable('ads')) {
            return ['topads' => collect(), 'middleads' => collect(), 'bottomads' => collect()];
        }

        $version = $this->cache->get('ads:version', '0');
        $cacheKey = "ads:page:{$version}:{$page}";
        return $this->cache->remember($cacheKey, CacheService::TTL_SHORT, function () use ($page) {
            if (Schema::hasColumn('ads', 'page') && Schema::hasColumn('ads', 'display_section')) {
                $top = Ads::where('page', $page)
                    ->where('display_section', 'top')
                    ->where('status', 'on')
                    ->inRandomOrder()
                    ->get();

                $middle = Ads::where('page', $page)
                    ->where('display_section', 'middle')
                    ->where('status', 'on')
                    ->inRandomOrder()
                    ->get();

                $bottom = Ads::where('page', $page)
                    ->where('display_section', 'bottom')
                    ->where('status', 'on')
                    ->inRandomOrder()
                    ->get();
            } else {
                $top = Ads::where('ad_id', 16)->where('status', '1')->inRandomOrder()->get();
                $middle = Ads::where('ad_id', 17)->where('status', '1')->inRandomOrder()->get();
                $bottom = Ads::where('ad_id', 18)->where('status', '1')->inRandomOrder()->get();
            }

            return [
                'topads'    => $top,
                'middleads' => $middle,
                'bottomads' => $bottom,
            ];
        });
    }

    public function clearAdsCache(): void
    {
        $this->cache->flushAdvertisements();
    }
}
