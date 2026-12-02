<?php

declare(strict_types=1);

namespace App\Contracts;

interface AdvertisementServiceInterface
{
    /**
     * Get active banners by page name.
     */
    public function getBanners(string $page = 'property');

    /**
     * Get advertisement sets by tier ID range.
     */
    public function getAdsByTier(int $startId = 1, int $endId = 3): array;

    /**
     * Get section ads (top, middle, bottom) for a specific page.
     */
    public function getPageAds(string $page): array;
}
