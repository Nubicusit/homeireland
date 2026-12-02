<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Property;
use App\Repositories\Contracts\PropertyRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PropertyRepository extends BaseRepository implements PropertyRepositoryInterface
{
    public function __construct(Property $model)
    {
        parent::__construct($model);
    }

    public function findById(int $id): ?Property
    {
        return Property::query()
            ->with(['User', 'property_images', 'testimonial', 'property_enquiries'])
            ->find($id);
    }

    public function getBySubscriptionTier(
        int $tier,
        int $limit = 8,
        bool $requirePaid = false,
        ?int $mainCat = null,
        array $filters = []
    ): Collection {
        $query = Property::query()
            ->with(['User', 'property_images'])
            ->where('status', 1)
            ->whereNotIn('main_cat', [9, 10, 11, 12])
            ->where('subcription_type', $tier)
            ->whereHas('User', fn ($q) => $q->where('status', 1))
            ->orderByDesc('id')
            ->take($limit);

        if ($mainCat !== null) {
            $query->where('main_cat', $mainCat);
        }

        if (!empty($filters['location'])) {
            $loc = trim((string) $filters['location']);
            $query->where(function ($q) use ($loc) {
                $q->orWhere('county', 'like', "%{$loc}%")
                  ->orWhere('city', 'like', "%{$loc}%")
                  ->orWhere('town', 'like', "%{$loc}%")
                  ->orWhere('street', 'like', "%{$loc}%")
                  ->orWhere('eir_code', 'like', "%{$loc}%");
            });
        }

        if (!empty($filters['county'])) {
            $query->where('county', 'like', '%' . $filters['county'] . '%');
        }

        if (!empty($filters['city'])) {
            $query->where('city', 'like', '%' . $filters['city'] . '%');
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', (float) $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', (float) $filters['max_price']);
        }

        if (!empty($filters['bedrooms'])) {
            $query->where('total_rooms', '>=', (int) $filters['bedrooms']);
        }

        if (!empty($filters['bathrooms'])) {
            $query->where('Bathrooms', '>=', (int) $filters['bathrooms']);
        }

        if ($requirePaid) {
            $query->where(function ($q) {
                $q->where('payment_status', 1)
                  ->orWhere('admin_pay', 1)
                  ->orWhereHas('User', function ($uq) {
                      $uq->where('role', 'admin')->orWhere('is_admin', 1);
                  });
            });
        }

        return $query->get();
    }

    public function getNeeded(int $mainCat, array $filters = [], int $perPage = 16): LengthAwarePaginator
    {
        $query = Property::query()
            ->with(['User', 'property_images'])
            ->where('status', 1)
            ->where('main_cat', $mainCat);

        if (!empty($filters['location'])) {
            $loc = trim((string) $filters['location']);
            $query->where(function ($q) use ($loc) {
                $q->orWhere('county', 'like', "%{$loc}%")
                  ->orWhere('city', 'like', "%{$loc}%")
                  ->orWhere('town', 'like', "%{$loc}%")
                  ->orWhere('street', 'like', "%{$loc}%")
                  ->orWhere('eir_code', 'like', "%{$loc}%");
            });
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', (float) $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', (float) $filters['max_price']);
        }

        if (!empty($filters['min_bathroom'])) {
            $query->where('Bathrooms', '>=', (int) $filters['min_bathroom']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', (int) $filters['user_id']);
        }

        return $query->orderByDesc('id')->paginate($perPage);
    }

    public function search(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = Property::query()
            ->with(['User', 'property_images'])
            ->where('status', 1);

        if (!empty($filters['county'])) {
            $query->where('county', 'like', '%' . $filters['county'] . '%');
        }

        if (!empty($filters['city'])) {
            $query->where('city', 'like', '%' . $filters['city'] . '%');
        }

        if (!empty($filters['main_cat'])) {
            $query->where('main_cat', $filters['main_cat']);
        }

        if (!empty($filters['search_type'])) {
            $type = $filters['search_type'];
            if ($type === 'f') {
                $query->where('subcription_type', 1);
            } elseif ($type === 's') {
                $query->where('subcription_type', 2);
            } elseif ($type === 'a') {
                $query->whereIn('subcription_type', [3, 4, 5]);
            }
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', (float) $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', (float) $filters['max_price']);
        }

        if (!empty($filters['bedrooms'])) {
            $query->where('total_rooms', '>=', (int) $filters['bedrooms']);
        }

        if (!empty($filters['bathrooms'])) {
            $query->where('Bathrooms', '>=', (int) $filters['bathrooms']);
        }

        return $query->orderByDesc('id')->paginate($perPage);
    }

    public function getSimilar(int $currentId, ?string $propertyType, int $limit = 8): Collection
    {
        return Property::query()
            ->with(['User', 'property_images'])
            ->where('status', 1)
            ->where('id', '!=', $currentId)
            ->when(!empty($propertyType), fn ($q) => $q->where('property_type', 'like', '%' . $propertyType . '%'))
            ->take($limit)
            ->get();
    }

    public function countActive(): int
    {
        return Property::query()->where('status', 1)->count();
    }
}
