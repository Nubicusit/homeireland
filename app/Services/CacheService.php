<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\CacheServiceInterface;
use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CacheService implements CacheServiceInterface
{
    public const TTL_SHORT = 300;       // 5 minutes
    public const TTL_MEDIUM = 3600;     // 1 hour
    public const TTL_LONG = 86400;      // 24 hours
    public const TTL_WEEK = 604800;     // 7 days

    public function remember(string $key, int $ttlSeconds, Closure $callback): mixed
    {
        return Cache::remember($key, $ttlSeconds, $callback);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return Cache::get($key, $default);
    }

    public function put(string $key, mixed $value, int $ttlSeconds = 3600): bool
    {
        return Cache::put($key, $value, $ttlSeconds);
    }

    public function forget(string $key): bool
    {
        return Cache::forget($key);
    }

    public function flushMasterData(): void
    {
        Cache::forever('master:version', (string) Str::uuid());

        $keys = [
            'master:counties',
            'master:vehicles',
            'master:brands',
            'master:colors',
            'master:fuels',
            'master:body_types',
            'master:facilities',
            'master:vat',
            'master:main_categories'
        ];

        foreach ($keys as $k) {
            Cache::forget($k);
        }
    }

    public function flushAdvertisements(): void
    {
        Cache::forever('ads:version', (string) Str::uuid());

        $keys = [
            'ads:active:all',
            'ads:active:top',
            'ads:active:middle',
            'ads:active:bottom'
        ];

        foreach ($keys as $k) {
            Cache::forget($k);
        }
    }

    public function flushHomeStats(): void
    {
        Cache::forget('home:counts');
        Cache::forget('admin:dashboard:stats');
    }
}

