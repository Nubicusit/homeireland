<?php

declare(strict_types=1);

namespace App\Providers;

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

use App\Repositories\Eloquent\AdvertisementRepository;
use App\Repositories\Eloquent\AutomobileRepository;
use App\Repositories\Eloquent\EnquiryRepository;
use App\Repositories\Eloquent\MasterDataRepository;
use App\Repositories\Eloquent\PropertyRepository;
use App\Repositories\Eloquent\UserRepository;

use App\Services\AdminDashboardService;
use App\Services\AdminService;
use App\Services\AdvertisementService;
use App\Services\AutomobileService;
use App\Services\CacheService;
use App\Services\EnquiryService;
use App\Services\MasterDataService;
use App\Services\PropertyService;
use App\Services\SecurityService;
use App\Services\UserPanelService;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // 1. Repositories (Data Access Layer)
        $this->app->bind(PropertyRepositoryInterface::class, PropertyRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(AutomobileRepositoryInterface::class, AutomobileRepository::class);
        $this->app->bind(AdvertisementRepositoryInterface::class, AdvertisementRepository::class);
        $this->app->bind(MasterDataRepositoryInterface::class, MasterDataRepository::class);
        $this->app->bind(EnquiryRepositoryInterface::class, EnquiryRepository::class);

        // 2. Services (Business Logic Layer)
        $this->app->singleton(CacheServiceInterface::class, CacheService::class);
        $this->app->bind(MasterDataServiceInterface::class, MasterDataService::class);
        $this->app->bind(PropertyServiceInterface::class, PropertyService::class);
        $this->app->bind(AutomobileServiceInterface::class, AutomobileService::class);
        $this->app->bind(AdvertisementServiceInterface::class, AdvertisementService::class);
        $this->app->bind(EnquiryServiceInterface::class, EnquiryService::class);
        $this->app->bind(AdminDashboardServiceInterface::class, AdminService::class);
        $this->app->bind(AdminServiceInterface::class, AdminService::class);
        $this->app->bind(SecurityServiceInterface::class, SecurityService::class);
        $this->app->bind(UserPanelServiceInterface::class, UserPanelService::class);
    }

    public function boot(): void
    {
        //
    }
}
