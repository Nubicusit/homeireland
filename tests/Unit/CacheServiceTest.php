<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\CacheService;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CacheServiceTest extends TestCase
{
    protected CacheService $cacheService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cacheService = new CacheService();
        Cache::flush();
    }

    public function test_remember_stores_and_returns_value(): void
    {
        $executed = 0;
        $callback = function () use (&$executed) {
            $executed++;
            return ['apple', 'banana'];
        };

        $result1 = $this->cacheService->remember('test:fruits', 300, $callback);
        $result2 = $this->cacheService->remember('test:fruits', 300, $callback);

        $this->assertSame(['apple', 'banana'], $result1);
        $this->assertSame(['apple', 'banana'], $result2);
        $this->assertSame(1, $executed, 'Callback should only be executed once while cached');
    }

    public function test_put_get_and_forget(): void
    {
        $this->cacheService->put('test:key', 'hello_world', 300);
        $this->assertSame('hello_world', $this->cacheService->get('test:key'));

        $this->cacheService->forget('test:key');
        $this->assertNull($this->cacheService->get('test:key'));
    }

    public function test_flush_master_data(): void
    {
        $this->cacheService->put('master:counties', ['Dublin', 'Cork'], 3600);
        $this->cacheService->put('master:brands', ['Toyota', 'BMW'], 3600);

        $this->cacheService->flushMasterData();

        $this->assertNull($this->cacheService->get('master:counties'));
        $this->assertNull($this->cacheService->get('master:brands'));
    }

    public function test_flush_advertisements(): void
    {
        $this->cacheService->put('ads:active:top', ['ad1'], 3600);
        $this->cacheService->flushAdvertisements();

        $this->assertNull($this->cacheService->get('ads:active:top'));
    }
}

