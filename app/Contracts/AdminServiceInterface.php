<?php

declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

interface AdminServiceInterface
{
    /**
     * Get aggregated KPI metrics for properties, automobiles, and agents in single optimized queries.
     */
    public function getDashboardMetrics(): array;

    /**
     * Get paginated properties with eager loaded relations (User, category, images) to eliminate N+1 queries.
     */
    public function getProperties(Request $request, int $perPage = 30): array;

    /**
     * Get paginated automobiles with eager loaded relations (User, images) to eliminate N+1 queries.
     */
    public function getAutomobiles(Request $request, int $perPage = 20): LengthAwarePaginator;

    /**
     * Get paginated agents / sellers with eager loaded listing counts (properties_count, automobiles_count)
     * eliminating 40 N+1 queries per request.
     */
    public function getAgents(Request $request, int $perPage = 20): LengthAwarePaginator;

    /**
     * Get paginated orders / payment history with eager relations.
     */
    public function getPaymentHistory(Request $request, int $perPage = 20): LengthAwarePaginator;

    /**
     * Get paginated property enquiries.
     */
    public function getPropertyEnquiries(Request $request, int $perPage = 20): LengthAwarePaginator;

    /**
     * Get ads listing with optimized lightweight user list.
     */
    public function getAds(Request $request, int $perPage = 20): array;
}

