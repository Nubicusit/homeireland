<?php

declare(strict_types=1);

namespace App\Contracts;

interface UserPanelServiceInterface
{
    /**
     * Get aggregated user dashboard data with eager loaded properties, automobiles, ads, and chats.
     */
    public function getDashboardData(int $userId): array;
}

