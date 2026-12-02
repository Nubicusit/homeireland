<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Property;
use App\Repositories\Contracts\PropertyRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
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

        $this->applySearchCriteria($query, $filters);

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

        if (is_numeric($filters['min_price'] ?? null)) {
            $query->where('price', '>=', (float) $filters['min_price']);
        }

        if (is_numeric($filters['max_price'] ?? null)) {
            $query->where('price', '<=', (float) $filters['max_price']);
        }

        if (!empty($filters['min_bathroom'])) {
            $query->where('Bathrooms', '>=', (int) $filters['min_bathroom']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', (int) $filters['user_id']);
        }

        return $query->orderByDesc('id')->paginate($perPage)->withQueryString();
    }

    public function search(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = Property::query()
            ->with(['User', 'property_images'])
            ->where('status', 1);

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

        $this->applySearchCriteria($query, $filters);

        return $query->orderByDesc('id')->paginate($perPage)->withQueryString();
    }

    private function applySearchCriteria(Builder $query, array $filters): void
    {
        if (!empty($filters['location']) && is_string($filters['location'])) {
            $loc = trim((string) $filters['location']);
            $query->where(function ($q) use ($loc) {
                $q->orWhere('county', 'like', "%{$loc}%")
                  ->orWhere('city', 'like', "%{$loc}%")
                  ->orWhere('town', 'like', "%{$loc}%")
                  ->orWhere('street', 'like', "%{$loc}%")
                  ->orWhere('eir_code', 'like', "%{$loc}%");
            });
        }

        if (!empty($filters['county']) && is_string($filters['county'])) {
            $query->where('county', 'like', '%' . $filters['county'] . '%');
        }

        if (!empty($filters['city']) && is_string($filters['city'])) {
            $query->where('city', 'like', '%' . $filters['city'] . '%');
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', (float) $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', (float) $filters['max_price']);
        }

        $lowerBeds = $filters['min_bed'] ?? $filters['bedrooms'] ?? null;
        $lowerBaths = $filters['min_bathroom'] ?? $filters['bathrooms'] ?? null;
        foreach ([
            ['total_rooms', '>=', $lowerBeds],
            ['total_rooms', '<=', $filters['max_bed'] ?? null],
            ['Bathrooms', '>=', $lowerBaths],
            ['no_tenants', '>=', $filters['no_tenants'] ?? null],
        ] as [$column, $operator, $value]) {
            if (is_numeric($value)) {
                $query->where($column, $operator, (int) $value);
            }
        }
        if (is_numeric($filters['user_id'] ?? null) && (int) $filters['user_id'] > 0) {
            $query->where('user_id', (int) $filters['user_id']);
        }

        $types = array_filter((array) ($filters['property_type'] ?? []), fn ($type) => is_string($type) && $type !== '');
        if ($types !== []) {
            $query->whereIn('property_type', $types);
        }

        $bedTypes = array_filter((array) ($filters['bed_type'] ?? []), fn ($type) => is_string($type) && $type !== '');
        if ($bedTypes !== []) {
            $query->whereExists(fn ($beds) => $beds->select('bed_type.id')->from('bed_type')
                ->whereColumn('bed_type.property_id', 'properties.id')
                ->whereIn('bed_type.bed_type_name', $bedTypes));
        }

        if (!empty($filters['preference']) && is_string($filters['preference'])) {
            $query->where('Preference', $filters['preference']);
        }

        foreach ([
            ['Available_from', '<=', $filters['fdate'] ?? null],
            ['Available_to', '>=', $filters['tdate'] ?? null],
        ] as [$column, $operator, $date]) {
            if (is_string($date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                $query->where(fn ($query) => $query->whereNull($column)->orWhereDate($column, $operator, $date));
            }
        }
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
