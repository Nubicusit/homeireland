<?php

declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Http\Request;

interface PropertyServiceInterface
{
    /**
     * Get home page properties organized by tiers with zero N+1 queries.
     */
    public function getHomeProperties(): array;

    /**
     * Get property detail payload with eager loaded images, ads, and similar properties.
     */
    public function getPropertyDetail(int $id): array;

    /**
     * Filter and search listings with eager loaded relations.
     */
    public function searchProperties(Request $request): array;

    /**
     * Get parking slots with safe fallback when parking_slots table is absent.
     */
    public function getParkingSlots(Request $request): array;

    /**
     * Get needed properties listings (Residential, Sharing, Commercial, Parking needed).
     */
    public function getNeededProperties(Request $request): array;

    /**
     * Get single parking slot detail.
     */
    public function getParkingSlotDetail(int $id): array;
}
