<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Contracts\AdvertisementServiceInterface;
use App\Models\Banner;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Tests\LocalDatabaseTestCase;

class AdminBannerTest extends LocalDatabaseTestCase
{
    public function test_admin_can_create_edit_publish_and_remove_a_banner(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true, 'status' => 1]));
        $service = app(AdvertisementServiceInterface::class);
        $this->assertCount(0, $service->getBanners());

        $this->post(route('admin.banners.save'), [
            'page' => 'property',
            'sort_order' => '10',
            'button_text' => 'Browse properties',
            'button_url' => '/filter-properties?search_type=all',
            'image' => UploadedFile::fake()->image('test-banner.png'),
        ])->assertRedirect(route('admin.banners'))->assertSessionHas('success');

        $banner = Banner::sole();
        $image = public_path('uploads/banner/' . $banner->image);
        try {
            $this->assertFileExists($image);
            $this->assertSame($banner->id, $service->getBanners()->sole()->id);
            $this->get('/')->assertOk()->assertSee('href="/filter-properties?search_type=all">Browse properties', false);

            $this->post('/admin/change_status', ['modal' => 'Banner', 'findid' => $banner->id, 'val' => 'inactive'])
                ->assertOk();
            $this->assertCount(0, $service->getBanners());

            $this->post(route('admin.banners.save'), [
                'id' => $banner->id,
                'page' => 'automobile',
                'button_text' => 'Browse vehicles',
                'button_url' => 'https://example.test/vehicles',
            ])->assertRedirect(route('admin.banners'));
            $this->assertSame('inactive', $banner->fresh()->status);
            $this->assertSame($banner->image, $banner->fresh()->image);
            $this->assertCount(0, $service->getBanners('automobile'));

            $this->post('/admin/change_status', ['modal' => 'Banner', 'findid' => $banner->id, 'val' => 'active'])
                ->assertOk();
            $this->get('/automobiles')->assertOk()->assertSee('href="https://example.test/vehicles">Browse vehicles', false);

            $this->post('/admin/change_order', ['modal' => 'Banner', 'findid' => $banner->id, 'val' => '2'])
                ->assertOk();
            $this->assertSame('2', (string) $service->getBanners('automobile')->sole()->sort_order);

            $this->from(route('admin.banners'))->post('/admin/delete_item', ['modal' => 'Banner', 'id' => $banner->id])
                ->assertRedirect(route('admin.banners'));
            $this->assertCount(0, $service->getBanners('automobile'));
        } finally {
            unlink($image);
        }
    }

    public function test_create_requires_an_image_and_rejects_unusable_button_urls(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true, 'status' => 1]));
        $this->from(route('admin.banners'))->post(route('admin.banners.save'), [
            'page' => 'property',
            'button_text' => 'Visit',
            'button_url' => 'invalid-address',
        ])->assertRedirect(route('admin.banners'))->assertSessionHasErrors(['image', 'button_url']);

        $this->get(route('admin.banners'))->assertOk()->assertSee('Enter an HTTP or HTTPS URL');
        $this->assertDatabaseCount('banners', 0);
    }
}
