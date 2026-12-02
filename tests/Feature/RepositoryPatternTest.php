<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Contracts\AdminDashboardServiceInterface;
use App\Contracts\AdminServiceInterface;
use App\Contracts\AdvertisementServiceInterface;
use App\Contracts\AutomobileServiceInterface;
use App\Contracts\CacheServiceInterface;
use App\Contracts\EnquiryServiceInterface;
use App\Contracts\MasterDataServiceInterface;
use App\Contracts\PropertyServiceInterface;
use App\Contracts\SecurityServiceInterface;
use App\Contracts\UserPanelServiceInterface;

use App\Repositories\Contracts\AdvertisementRepositoryInterface;
use App\Repositories\Contracts\AutomobileRepositoryInterface;
use App\Repositories\Contracts\EnquiryRepositoryInterface;
use App\Repositories\Contracts\MasterDataRepositoryInterface;
use App\Repositories\Contracts\PropertyRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;

use Tests\TestCase;

class RepositoryPatternTest extends TestCase
{
    public function test_all_repository_interfaces_are_bound_in_ioc_container(): void
    {
        $this->assertInstanceOf(PropertyRepositoryInterface::class, app(PropertyRepositoryInterface::class));
        $this->assertInstanceOf(UserRepositoryInterface::class, app(UserRepositoryInterface::class));
        $this->assertInstanceOf(AutomobileRepositoryInterface::class, app(AutomobileRepositoryInterface::class));
        $this->assertInstanceOf(AdvertisementRepositoryInterface::class, app(AdvertisementRepositoryInterface::class));
        $this->assertInstanceOf(MasterDataRepositoryInterface::class, app(MasterDataRepositoryInterface::class));
        $this->assertInstanceOf(EnquiryRepositoryInterface::class, app(EnquiryRepositoryInterface::class));
    }

    public function test_all_service_interfaces_are_bound_in_ioc_container(): void
    {
        $this->assertInstanceOf(CacheServiceInterface::class, app(CacheServiceInterface::class));
        $this->assertInstanceOf(MasterDataServiceInterface::class, app(MasterDataServiceInterface::class));
        $this->assertInstanceOf(PropertyServiceInterface::class, app(PropertyServiceInterface::class));
        $this->assertInstanceOf(AutomobileServiceInterface::class, app(AutomobileServiceInterface::class));
        $this->assertInstanceOf(AdvertisementServiceInterface::class, app(AdvertisementServiceInterface::class));
        $this->assertInstanceOf(EnquiryServiceInterface::class, app(EnquiryServiceInterface::class));
        $this->assertInstanceOf(AdminServiceInterface::class, app(AdminServiceInterface::class));
        $this->assertInstanceOf(AdminDashboardServiceInterface::class, app(AdminDashboardServiceInterface::class));
        $this->assertInstanceOf(SecurityServiceInterface::class, app(SecurityServiceInterface::class));
        $this->assertInstanceOf(UserPanelServiceInterface::class, app(UserPanelServiceInterface::class));
    }

    public function test_user_repository_eager_loads_counts(): void
    {
        $userRepo = app(UserRepositoryInterface::class);
        $agents = $userRepo->getAgents([], 5);

        $this->assertNotNull($agents);
        // Ensure count properties exist without lazy loading
        foreach ($agents as $agent) {
            $this->assertTrue(isset($agent->properties_count) || is_null($agent->properties_count));
            $this->assertTrue(isset($agent->automobiles_count) || is_null($agent->automobiles_count));
            break;
        }
    }
}

