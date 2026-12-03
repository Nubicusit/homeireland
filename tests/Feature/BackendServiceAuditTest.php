<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Constants\Role;
use App\Contracts\MasterDataServiceInterface;
use App\Models\Adverisement;
use App\Models\User;
use App\Services\AdminDashboardService;
use App\Services\AdminService;
use App\Services\AdvertisementService;
use App\Services\AutomobileService;
use App\Services\EnquiryService;
use App\Services\UserPanelService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tests\LocalDatabaseTestCase;

class BackendServiceAuditTest extends LocalDatabaseTestCase
{
    public function test_master_data_returns_real_catalogs_and_refreshes_scoped_cache_keys(): void
    {
        $service = app(MasterDataServiceInterface::class);
        $catalogs = [
            ['getCounties', 'ie_counties', 'name', [], 'Dublin'],
            ['getTowns', 'ie_towns', 'name', ['county' => 'Dublin', 'county_id' => 1], 'Swords'],
            ['getVehicles', 'type_automobiles', 'auto_name', ['status' => 1], 'Cars'],
            ['getBrands', 'brand', 'brand_name', ['type_id' => 1, 'status' => 1], 'Example Motors'],
            ['getModels', 'brand_model', 'model_name', ['type_id' => 1, 'brand_id' => 1], 'Example Model'],
            ['getColors', 'color', 'color_name', ['status' => 1], 'Blue'],
            ['getFuelTypes', 'fuel_type', 'fuel_name', [], 'Electric'],
            ['getBodyTypes', 'body_type', 'body_name', ['status' => 1], 'Hatchback'],
            ['getVatRates', 'vat', 'vat', [], 23],
            ['getFacilities', 'facilities', 'name', [], 'Broadband'],
            ['getMainCategories', 'main_category', 'main_name', [], 'Residential'],
        ];
        foreach ($catalogs as [$method, $table, $column, $fields, $value]) {
            DB::table($table)->insert($fields + [$column => $value]);
        }

        foreach ($catalogs as [$method, $table, $column, $fields, $value]) {
            $this->assertSame($value, $service->{$method}()->sole()->{$column}, $method);
        }
        $this->assertSame('Swords', $service->getTowns(1)->sole()->name);
        $this->assertTrue($service->getTowns(2)->isEmpty());
        $this->assertSame('Example Model', $service->getModels(1)->sole()->model_name);
        $this->assertTrue($service->getModels(2)->isEmpty());

        DB::table('ie_towns')->insert(['name' => 'Dundrum', 'county' => 'Dublin', 'county_id' => 1]);
        $this->assertCount(1, $service->getTowns(1));
        $service->clearCache();
        $this->assertSame(['Dundrum', 'Swords'], $service->getTowns(1)->pluck('name')->all());
    }

    public function test_admin_dashboards_count_current_seller_role_and_listing_tiers(): void
    {
        $agent = User::factory()->create(['role' => Role::AGENT]);
        $seller = User::factory()->create(['role' => Role::SELLER]);
        User::factory()->create(['role' => Role::ADMIN]);
        DB::table('properties')->insert([
            ['user_id' => $agent->id, 'main_cat' => 1, 'subcription_type' => 3, 'payment_status' => 1],
            ['user_id' => $seller->id, 'main_cat' => 1, 'subcription_type' => 2, 'payment_status' => 2],
        ]);
        DB::table('automobiles')->insert([
            'user_id' => $seller->id, 'type' => 1, 'brand' => 0, 'modal' => 0, 'subcription_type' => 1,
        ]);

        foreach ([AdminService::class, AdminDashboardService::class] as $class) {
            $result = app($class)->getDashboardMetrics();
            $this->assertSame(1, $result['prop']['agent_count']);
            $this->assertSame(1, $result['prop']['user_count']);
            $this->assertSame(1, $result['prop']['property_agent_count']);
            $this->assertSame(1, $result['prop']['property_expired_count']);
            $this->assertSame(1, $result['prop']['auto_featured_count']);
            $this->assertSame(3, $result['agentcount']);
        }
    }

    public function test_dashboard_aggregates_owned_data_and_visible_property_enquiries(): void
    {
        $agent = User::factory()->create(['role' => Role::AGENT]);
        $seller = User::factory()->create(['role' => Role::SELLER]);
        $agentProperty = DB::table('properties')->insertGetId(['user_id' => $agent->id, 'main_cat' => 1]);
        $sellerProperty = DB::table('properties')->insertGetId(['user_id' => $seller->id, 'main_cat' => 1]);
        foreach ([$agent->id, $seller->id] as $ownerId) {
            DB::table('ads')->insert(['user_id' => $ownerId]);
            DB::table('automobiles')->insert(['user_id' => $ownerId, 'type' => 1, 'brand' => 0, 'modal' => 0]);
            DB::table('chats')->insert(['user_id' => $ownerId, 'message' => 'Local chat']);
        }
        DB::table('property_enquiries')->insert([
            ['property_id' => $agentProperty, 'show' => 1, 'view_user' => 1],
            ['property_id' => $agentProperty, 'show' => 1, 'view_user' => 0],
            ['property_id' => $agentProperty, 'show' => 0, 'view_user' => 1],
            ['property_id' => $sellerProperty, 'show' => 1, 'view_user' => 1],
        ]);

        $result = app(UserPanelService::class)->getDashboardData($agent->id);
        $this->assertSame($agentProperty, $result['myproperties']->sole()->id);
        $this->assertEquals($agent->id, $result['myautomobiles']->sole()->user_id);
        $this->assertEquals($agent->id, $result['ads']->sole()->user_id);
        $this->assertEquals($agent->id, $result['chats']->sole()->user_id);
        $this->assertSame(2, $result['prop']['enquiry_all_count']);
        $this->assertSame(1, $result['enquiries_view']);
    }

    public function test_ads_respect_tier_payment_and_banner_cache_invalidation(): void
    {
        $service = app(AdvertisementService::class);
        DB::table(Adverisement::tableName())->insert(['id' => 16, 'status' => 1, 'payment_status' => 1]);
        $paid = DB::table('ads')->insertGetId(['ad_id' => 16, 'status' => 1, 'payment_status' => 1]);
        $unpaid = DB::table('ads')->insertGetId(['ad_id' => 16, 'status' => 1, 'payment_status' => 0]);
        $this->assertSame([$paid], $service->getAdsByTier(16, 16)[16]->pluck('id')->all());
        $this->assertEqualsCanonicalizing([$paid, $unpaid], $service->getPageAds('property')['topads']->pluck('id')->all());

        DB::table('banners')->insert([
            ['heading' => 'Later', 'page' => 'property', 'status' => 'active', 'sort_order' => 2],
            ['heading' => 'First', 'page' => 'property', 'status' => 'active', 'sort_order' => 1],
            ['heading' => 'Inactive', 'page' => 'property', 'status' => 'inactive', 'sort_order' => 0],
        ]);
        $this->assertSame(['First', 'Later'], $service->getBanners()->pluck('heading')->all());
        DB::table('banners')->where('heading', 'First')->update(['status' => 'inactive']);
        $this->assertCount(2, $service->getBanners());
        $service->clearAdsCache();
        $this->assertSame(['Later'], $service->getBanners()->pluck('heading')->all());
    }

    public function test_vehicle_catalog_and_details_respect_status_and_record_views(): void
    {
        $seller = User::factory()->create();
        $live = DB::table('automobiles')->insertGetId([
            'user_id' => $seller->id, 'type' => 1, 'brand' => 1, 'modal' => 1, 'status' => 1, 'view_count' => 4,
        ]);
        $inactive = DB::table('automobiles')->insertGetId([
            'user_id' => $seller->id, 'type' => 1, 'brand' => 1, 'modal' => 1, 'status' => 0, 'view_count' => 0,
        ]);
        DB::table('brand_model')->insert([
            ['brand_id' => 1, 'type_id' => 1, 'model_name' => 'Visible', 'status' => 1],
            ['brand_id' => 1, 'type_id' => 1, 'model_name' => 'Hidden', 'status' => 0],
        ]);

        $service = app(AutomobileService::class);
        $this->assertSame([$live], $service->getFeaturedAutomobiles()->pluck('id')->all());
        $this->assertSame('Visible', $service->getBrandModels(1)->sole()->model_name);
        $this->assertSame('Visible', $service->getFilterDropdowns()[1]->sole()->model_name);
        $this->assertSame($live, $service->getAutomobileDetail($live)->id);
        $this->assertDatabaseHas('automobiles', ['id' => $live, 'view_count' => 5]);
        $this->assertNull($service->getAutomobileDetail($inactive));
    }

    public function test_contact_service_persists_an_enquiry_for_admin_review(): void
    {
        $fields = ['name' => 'Example Sender', 'email' => 'sender@example.test', 'phone' => '123456789',
            'subject' => 'Support request', 'message' => 'Please help with my listing.'];
        $this->assertTrue(app(EnquiryService::class)->storeContactEnquiry($fields));
        $this->assertDatabaseHas('ads_enquiries', $fields + ['status' => 1]);
    }

    public function test_admin_searches_paid_orders_and_agents_with_combined_filters(): void
    {
        $agent = User::factory()->create(['role' => Role::AGENT, 'name' => 'Example Agent']);
        $seller = User::factory()->create(['role' => Role::SELLER, 'name' => 'Example Seller']);
        foreach ([[$agent, 'PAID', 1], [$agent, 'PENDING', 0], [$seller, 'SELLER', 1]] as [$owner, $code, $paid]) {
            DB::table('orders')->insert([
                'customer_id' => $owner->id, 'token' => $code, 'order_id' => $code, 'unique_id' => $code,
                'payment_status' => $paid, 'category' => 'property', 'amount' => 20, 'created_at' => '2026-11-15 10:00:00',
            ]);
        }

        $service = app(AdminService::class);
        $users = $service->getAgents(Request::create('/', 'GET', ['role' => 'pseller', 'keyword' => 'Example']));
        $this->assertSame([$seller->id], $users->pluck('id')->all());
        $orders = $service->getPaymentHistory(Request::create('/', 'GET', [
            'category' => 'property', 'keyword' => 'Agent', 'fdate' => '2026-11-15', 'tdate' => '2026-11-15',
        ]));
        $this->assertSame(['PAID'], $orders->pluck('unique_id')->all());
    }
}
