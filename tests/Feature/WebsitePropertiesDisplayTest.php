<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Property;
use Tests\TestCase;

class WebsitePropertiesDisplayTest extends TestCase
{
    public function test_homepage_displays_active_properties(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Active standard and agent properties should appear in rendered HTML
        $activeCount = Property::where('status', 1)->whereNotIn('main_cat', [9, 10, 11, 12])->count();
        if ($activeCount > 0) {
            $response->assertSee('property-item', false);
        }
    }

    public function test_residential_rent_filter_displays_properties(): void
    {
        $response = $this->get('/filter-properties?search_type=all&main_cat=1');
        $response->assertStatus(200);
        $response->assertSee('Residential Rent', false);
    }

    public function test_residential_sale_filter_displays_properties(): void
    {
        $response = $this->get('/filter-properties?search_type=all&main_cat=5');
        $response->assertStatus(200);
        $response->assertSee('Residential Sale', false);
    }

    public function test_needed_properties_page_displays_properties(): void
    {
        $response = $this->get('/view_needed?search_type=all&main_cat=9');
        $response->assertStatus(200);
        $response->assertSee('Needed', false);
    }
}
