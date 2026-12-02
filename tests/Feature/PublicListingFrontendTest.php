<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\LocalDatabaseTestCase;

class PublicListingFrontendTest extends LocalDatabaseTestCase
{
    public function test_property_filters_survive_pagination_and_browse_all_clears_the_category(): void
    {
        $owner = User::factory()->create();
        for ($index = 0; $index < 16; $index++) {
            DB::table('properties')->insert([
                'user_id' => $owner->id,
                'main_cat' => 1,
                'status' => 1,
                'county' => 'Dublin',
                'total_rooms' => 3,
                'Bathrooms' => 2,
                'price' => 1400,
            ]);
        }
        DB::table('properties')->insert([
            'user_id' => $owner->id, 'main_cat' => 5, 'status' => 1, 'county' => 'Galway',
            'total_rooms' => 1, 'Bathrooms' => 1, 'price' => 600,
        ]);

        $response = $this->get('/filter-properties?main_cat=1&location=Dublin&min_bed=2&min_bathroom=2');
        $response->assertOk()->assertViewHas('allproperties', fn ($listings) => $listings->total() === 16);
        $nextPage = $response->viewData('allproperties')->nextPageUrl();
        $this->assertStringContainsString('location=Dublin', $nextPage);
        $this->get($nextPage)->assertOk()->assertViewHas('allproperties', fn ($listings) => $listings->count() === 1);
        $this->get('/filter-properties?search_type=all')
            ->assertOk()->assertViewHas('allproperties', fn ($listings) => $listings->total() === 17);
    }

    public function test_vehicle_search_filters_by_year_and_links_to_the_matching_detail(): void
    {
        $owner = User::factory()->create();
        $type = DB::table('type_automobiles')->insertGetId(['auto_name' => 'Cars', 'status' => 1]);
        $brand = DB::table('brand')->insertGetId(['brand_name' => 'Sample Motors', 'type_id' => $type, 'status' => 1]);
        $model = DB::table('brand_model')->insertGetId(['model_name' => 'Sample Model', 'brand_id' => $brand, 'type_id' => $type, 'status' => 1]);
        $listings = [];
        foreach (['2020', '2022'] as $year) {
            $listings[$year] = DB::table('automobiles')->insertGetId([
                'user_id' => $owner->id, 'main_cat' => $type, 'brand' => $brand, 'modal' => $model,
                'year' => $year, 'type' => 3, 'subcription_type' => 2, 'status' => 1,
            ]);
        }

        $url = "/filterautomobiles?vehicle={$type}&brand={$brand}&modal={$model}&year=2020";
        $this->get($url)->assertOk()
            ->assertSee(url('automobile/' . $listings['2020']), false)
            ->assertDontSee(url('automobile/' . $listings['2022']), false)
            ->assertSee('For Hire');
        $this->get('/automobile/' . $listings['2020'])->assertOk()->assertSee('Quick enquiry');
    }

    public function test_parking_search_and_details_work_with_the_migrated_schema(): void
    {
        $owner = User::factory()->create();
        $id = DB::table('parking_slots')->insertGetId([
            'user_id' => $owner->id,
            'name' => 'Central parking space',
            'town' => 'Galway',
            'status' => 'active',
        ]);

        $this->get('/filter-slots?city=Galway')->assertOk()->assertSee(url('slot' . $id), false);
        $this->get('/slot' . $id)->assertOk()->assertSee('Central parking space');
    }

    public function test_property_enquiry_posts_against_the_listing(): void
    {
        $owner = User::factory()->create();
        $id = DB::table('properties')->insertGetId(['user_id' => $owner->id, 'main_cat' => 1, 'status' => 1]);

        $this->get('/property' . $id)->assertOk()->assertSee('name="property_id" value="' . $id . '"', false);
        $this->from('/property' . $id)->post('/enquiries', [
            'property_id' => $id,
            'name' => 'Browser Test',
            'email' => 'browser-test@example.test',
            'phone' => '012345678',
            'message' => 'Please share the viewing schedule.',
        ])->assertRedirect('/property' . $id)->assertSessionHas('success');

        $this->assertDatabaseHas('property_enquiries', ['property_id' => $id, 'email' => 'browser-test@example.test']);
    }
}
