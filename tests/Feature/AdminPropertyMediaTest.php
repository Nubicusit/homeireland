<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\LocalDatabaseTestCase;

class AdminPropertyMediaTest extends LocalDatabaseTestCase
{
    public function test_admin_can_save_needed_property_media_when_another_tab_has_changed_the_session(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $needed = Property::forceCreate(['main_cat' => 9, 'user_id' => $admin->id]);
        $other = Property::forceCreate(['main_cat' => 1, 'user_id' => $admin->id]);
        $videoUrl = 'https://www.youtube.com/watch?v=example';
        $originalPublicPath = public_path();
        $publicPath = sys_get_temp_dir() . '/homeireland-property-media-' . Str::uuid();
        File::ensureDirectoryExists($publicPath . '/uploads/properties');
        File::ensureDirectoryExists($publicPath . '/watermark');
        File::copy($originalPublicPath . '/watermark/Logo.png', $publicPath . '/watermark/Logo.png');

        try {
            $this->actingAs($admin)->withSession(['property_id' => $needed->id])
                ->get('/admin/property_media')
                ->assertOk()
                ->assertSee('action="/admin/media_store"', false)
                ->assertSee('name="property_id"', false);

            $this->app->usePublicPath($publicPath);
            $this->withSession(['property_id' => $other->id])
                ->post('/admin/media_store', [
                    'property_id' => $needed->id,
                    'Youtube_video_url' => $videoUrl,
                    'list_image' => UploadedFile::fake()->image('cover.png'),
                    'extra_img' => [UploadedFile::fake()->image('gallery.png')],
                ])
                ->assertRedirect('/admin/properties')
                ->assertSessionHas('success');

            $needed->refresh();
            $this->assertSame($videoUrl, $needed->Youtube_video_url);
            $this->assertFileExists($publicPath . '/uploads/properties/' . $needed->main_image);
            $this->assertDatabaseHas('property_images', ['property_id' => $needed->id]);
            $this->assertNull($other->fresh()->main_image);
        } finally {
            $this->app->usePublicPath($originalPublicPath);
            File::deleteDirectory($publicPath);
        }
    }

    public function test_missing_property_returns_to_the_list_with_an_error(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->withSession(['property_id' => 9999])
            ->post('/admin/media_store', ['property_id' => 9999])
            ->assertRedirect('/admin/properties')
            ->assertSessionHas('error');
    }
}
