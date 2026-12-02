<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\PropertyEnquiry;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface EnquiryRepositoryInterface extends BaseRepositoryInterface
{
    public function getPropertyEnquiries(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function getAdEnquiries(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function countUnread(): int;
}

