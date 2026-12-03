<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Constants\Role;
use App\Models\Adverisement;
use App\Models\User;
use App\Repositories\Contracts\AdvertisementRepositoryInterface;
use App\Repositories\Contracts\AutomobileRepositoryInterface;
use App\Repositories\Contracts\EnquiryRepositoryInterface;
use App\Repositories\Contracts\PropertyRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\AdminService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tests\LocalDatabaseTestCase;

class BackendRepositoryTest extends LocalDatabaseTestCase
{
    public function test_user_repository_crud_and_role_filters(): void
    {
        $repository = app(UserRepositoryInterface::class);
        $agent = $repository->create([
            'name' => 'Example Agent', 'email' => 'repo-agent@example.test', 'role' => Role::AGENT,
            'password' => 'synthetic-fixture-password',
        ]);
        $seller = User::factory()->create(['role' => Role::SELLER, 'status' => 0]);
        $this->assertSame($agent->id, $repository->findByEmail('repo-agent@example.test')->id);
        $this->assertTrue($repository->update($agent->id, ['name' => 'Updated Agent']));
        $this->assertSame('Updated Agent', $repository->findOrFail($agent->id)->name);
        $this->assertSame([$agent->id], $repository->getAgents(['search' => 'Updated'])->pluck('id')->all());
        $this->assertSame([$seller->id], $repository->getPersonalSellers(['search' => $seller->email])->pluck('id')->all());
        $this->assertSame([$agent->id], $repository->getActiveUsers()->pluck('id')->all());
        $this->assertSame(1, $repository->countByRole(Role::AGENT));
        $this->assertSame(1, $repository->count(['role' => [Role::SELLER]]));
        $this->assertSame([$seller->id], $repository->findWhere(['role' => [Role::SELLER], 'status' => 0])->pluck('id')->all());
        $this->assertCount(2, $repository->all());
        $this->assertSame($seller->id, $repository->paginate(1)->items()[0]->id);
        $this->assertTrue($repository->delete($agent->id));
        $this->assertFalse($repository->delete($agent->id));
        $this->assertFalse($repository->update($agent->id, ['name' => 'Missing']));
    }

    public function test_vehicle_repository_filters_fuel_and_returns_active_listings(): void
    {
        $seller = User::factory()->create();
        $listing = ['user_id' => $seller->id, 'type' => 1, 'brand' => 1, 'modal' => 1,
            'county' => 'Dublin', 'price' => 8000, 'body_type' => 'Hatchback'];
        $electric = DB::table('automobiles')->insertGetId($listing + ['status' => 1, 'fuel_type' => 'Electric']);
        $petrol = DB::table('automobiles')->insertGetId($listing + ['status' => 'active', 'fuel_type' => 'Petrol']);
        DB::table('automobiles')->insert($listing + ['status' => 0, 'fuel_type' => 'Electric']);

        $repository = app(AutomobileRepositoryInterface::class);
        $filters = ['fuel' => 'Electric', 'brand' => 1, 'modal' => 1, 'county' => 'Dublin',
            'min_price' => 5000, 'max_price' => 10000, 'body_type' => 'Hatchback'];
        $this->assertSame([$electric], $repository->search($filters)->pluck('id')->all());
        $this->assertSame($seller->id, $repository->findWithRelations($electric)->user->id);
        $this->assertSame([$petrol, $electric], $repository->getActiveListings()->pluck('id')->all());
        $this->assertSame(2, $repository->countActive());
    }

    public function test_ad_repository_filters_by_position_page_and_status(): void
    {
        $table = Adverisement::tableName();
        $property = DB::table($table)->insertGetId(['position' => 'top', 'page_name' => 'property', 'status' => 1]);
        $auto = DB::table($table)->insertGetId(['position' => 'top', 'page_name' => 'automobiles', 'status' => 1]);
        $bottom = DB::table($table)->insertGetId(['position' => 'bottom', 'page_name' => 'property', 'status' => 1]);
        DB::table($table)->insert(['position' => 'top', 'page_name' => 'property', 'status' => 0]);

        $repository = app(AdvertisementRepositoryInterface::class);
        $this->assertEqualsCanonicalizing([$property, $auto], $repository->getActiveByPlacement('top')->pluck('id')->all());
        $this->assertEqualsCanonicalizing([$property, $auto, $bottom], $repository->getAllActive()->pluck('id')->all());
        $this->assertSame([$property], $repository->findByPlacementAndPage('top', 'property')->pluck('id')->all());
    }

    public function test_enquiry_repository_searches_messages_and_counts_unread_entries(): void
    {
        $unread = DB::table('property_enquiries')->insertGetId(['message' => 'Please arrange a viewing', 'view_user' => 1]);
        DB::table('property_enquiries')->insert(['message' => 'Already followed up', 'view_user' => 0]);
        DB::table('ads_enquiries')->insert(['message' => 'Advert enquiry']);

        $repository = app(EnquiryRepositoryInterface::class);
        $this->assertSame([$unread], $repository->getPropertyEnquiries(['search' => 'viewing'])->pluck('id')->all());
        $this->assertSame(1, $repository->countUnread());
        $this->assertSame('Advert enquiry', $repository->getAdEnquiries()->items()[0]->message);
    }

    public function test_admin_property_listing_filters_without_deleting_existing_rows(): void
    {
        $owner = User::factory()->create();
        $fields = ['user_id' => $owner->id, 'main_cat' => 1, 'subcription_type' => 1];
        $published = DB::table('properties')->insertGetId($fields + ['status' => 1]);
        $unassigned = DB::table('properties')->insertGetId(['user_id' => 0] + $fields + ['status' => 1]);
        DB::table('properties')->insert($fields + ['status' => 0]);

        $result = app(AdminService::class)->getProperties(Request::create('/', 'GET', [
            'status' => 1, 'type' => 1, 'main_cat' => 1,
        ]));
        $this->assertSame([$published], $result['properties']->pluck('id')->all());
        $this->assertDatabaseHas('properties', ['id' => $unassigned, 'user_id' => 0]);
        $this->assertSame(2, app(PropertyRepositoryInterface::class)->countActive());
    }
}
