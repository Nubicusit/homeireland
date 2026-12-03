<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\PropertyEnquiry;
use App\Models\User;
use DOMDocument;
use DOMXPath;
use Tests\LocalDatabaseTestCase;

class AdminPropertyEnquiriesTest extends LocalDatabaseTestCase
{
    public function test_each_enquiry_displays_its_own_category_including_unknown_types(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $expectedCategories = [];

        foreach ([
            [null, 'Unknown'],
            [1, 'Homeireland'],
            [0, 'Unknown'],
            [2, 'Property'],
            [99, 'Unknown'],
            [3, 'Automobiles'],
            [4, 'Homeireland'],
            [null, 'Unknown'],
        ] as [$type, $category]) {
            $enquiry = PropertyEnquiry::create(['type' => $type, 'name' => 'Example enquiry']);
            $expectedCategories[$enquiry->id] = $category;
        }

        $response = $this->actingAs($admin)->get('/admin/property_enquiries')->assertOk();

        $document = new DOMDocument();
        $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
        $rows = new DOMXPath($document);

        foreach ($expectedCategories as $id => $category) {
            $label = sprintf('#ENQ-%05d', $id);
            $this->assertSame($category, $rows->evaluate(
                "normalize-space(//tr[td[2]/span[normalize-space(.) = '{$label}']]/td[3])",
            ), "Unexpected category for {$label}");
        }
    }
}
