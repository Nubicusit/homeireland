<?php

declare(strict_types=1);

namespace App\Services;

use App\Constants\Role;
use App\Contracts\AdminDashboardServiceInterface;
use App\Models\Automobiles;
use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class AdminDashboardService implements AdminDashboardServiceInterface
{
    public function getDashboardMetrics(): array
    {
        $propStats = Schema::hasTable('properties')
            ? Property::query()
                ->selectRaw('
                    count(*) as total,
                    coalesce(sum(case when subcription_type = 2 then 1 else 0 end), 0) as standard_count,
                    coalesce(sum(case when subcription_type = 1 then 1 else 0 end), 0) as featured_count,
                    coalesce(sum(case when subcription_type in (3, 4, 5) then 1 else 0 end), 0) as agent_count,
                    coalesce(sum(case when payment_status = 2 then 1 else 0 end), 0) as expired_count
                ')
                ->first()
            : null;

        $autoStats = Schema::hasTable('automobiles')
            ? Automobiles::query()
                ->selectRaw('
                    count(*) as total,
                    coalesce(sum(case when subcription_type = 2 then 1 else 0 end), 0) as standard_count,
                    coalesce(sum(case when subcription_type = 1 then 1 else 0 end), 0) as featured_count,
                    coalesce(sum(case when subcription_type in (3, 4, 5) then 1 else 0 end), 0) as agent_count,
                    coalesce(sum(case when payment_status = 2 then 1 else 0 end), 0) as expired_count
                ')
                ->first()
            : null;

        $userStats = Schema::hasTable('users')
            ? User::query()
                ->selectRaw('
                    count(*) as total,
                    coalesce(sum(case when role = ? then 1 else 0 end), 0) as agent_count,
                    coalesce(sum(case when role = ? then 1 else 0 end), 0) as seller_count
                ', [Role::AGENT, Role::SELLER])
                ->first()
            : null;

        $prop = [
            'propertycount_all'        => (int) ($propStats->total ?? 0),
            'property_standard_count'  => (int) ($propStats->standard_count ?? 0),
            'property_featured_count'  => (int) ($propStats->featured_count ?? 0),
            'property_agent_count'     => (int) ($propStats->agent_count ?? 0),
            'property_expired_count'   => (int) ($propStats->expired_count ?? 0),
            'autocount_all'            => (int) ($autoStats->total ?? 0),
            'auto_standard_count'      => (int) ($autoStats->standard_count ?? 0),
            'auto_featured_count'      => (int) ($autoStats->featured_count ?? 0),
            'auto_agent_count'         => (int) ($autoStats->agent_count ?? 0),
            'auto_expired_count'       => (int) ($autoStats->expired_count ?? 0),
            'agent_count'              => (int) ($userStats->agent_count ?? 0),
            'user_count'               => (int) ($userStats->seller_count ?? 0),
        ];

        return [
            'prop'            => $prop,
            'automobilecount' => (int) ($autoStats->total ?? 0),
            'agentcount'      => (int) ($userStats->total ?? 0),
        ];
    }
}
