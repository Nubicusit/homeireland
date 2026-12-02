<?php

declare(strict_types=1);

namespace App\Contracts;

use Closure;

interface CacheServiceInterface
{
    /**
     * Get an item from the cache, or execute the given Closure and store the result.
     *
     * @template T
     * @param string $key
     * @param int $ttlSeconds
     * @param Closure(): T $callback
     * @return T
     */
    public function remember(string $key, int $ttlSeconds, Closure $callback): mixed;

    public function get(string $key, mixed $default = null): mixed;

    public function put(string $key, mixed $value, int $ttlSeconds = 3600): bool;

    public function forget(string $key): bool;

    public function flushMasterData(): void;

    public function flushAdvertisements(): void;

    public function flushHomeStats(): void;
}

