<?php

declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Http\Request;

interface AutomobileServiceInterface
{
    /**
     * Get featured automobiles for homepage with eager loaded images and seller.
     */
    public function getFeaturedAutomobiles(int $limit = 4);

    /**
     * Get dropdown options for automobile filter sidebar.
     */
    public function getFilterDropdowns(): array;

    /**
     * Search automobiles with filters and pagination.
     */
    public function searchAutomobiles(Request $request);

    /**
     * Get automobile detail with images, seller, and ads.
     */
    public function getAutomobileDetail(int $id);

    /**
     * Dynamic models list by brand ID.
     */
    public function getBrandModels(int $brandId);
}
