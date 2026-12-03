<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\PropertyEnquiry;
use App\Repositories\Contracts\EnquiryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class EnquiryRepository extends BaseRepository implements EnquiryRepositoryInterface
{
    public function __construct(PropertyEnquiry $model)
    {
        parent::__construct($model);
    }

    public function getPropertyEnquiries(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->newQuery(['property'])
            ->orderByDesc('id');

        if (!empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', $s)
                  ->orWhere('email', 'like', $s)
                  ->orWhere('phone', 'like', $s)
                  ->orWhere('message', 'like', $s);
            });
        }

        return $query->paginate($perPage);
    }

    public function getAdEnquiries(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return DB::table('ads_enquiries')
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function countUnread(): int
    {
        return $this->newQuery()->where('view_user', 1)->count();
    }
}

