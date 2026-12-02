<?php

declare(strict_types=1);

namespace App\Contracts;

interface AdminDashboardServiceInterface
{
    /**
     * Get aggregated KPI metrics for properties, automobiles, and agents in single optimized queries.
     */
    public function getDashboardMetrics(): array;
}
