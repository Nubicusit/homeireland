<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Term;
use App\Models\User;
use Tests\LocalDatabaseTestCase;

class AdminPolicyManagementTest extends LocalDatabaseTestCase
{
    public function test_admin_can_view_cookie_policy_page(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->withSession(['last_activity' => now()])
            ->actingAs($admin)
            ->get('/admin/cookie');

        $response->assertStatus(200);
        $response->assertSee('cookie-editor', false);
        $response->assertSee('privacy-editor', false);
        $response->assertSee('equality-editor', false);
        $response->assertSee('terms-editor', false);
        $response->assertSee('quill.snow.css', false);
        $response->assertSee('quill.min.js', false);
    }

    public function test_admin_can_update_policies(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $term = new Term();
        $term->cookie = 'Original cookie policy';
        $term->privacy = 'Privacy policy';
        $term->equality = 'Equality policy';
        $term->terms = 'Terms of use';
        $term->save();

        $response = $this->withSession(['last_activity' => now()])
            ->actingAs($admin)
            ->put('/admin/cookie', [
                'cookie' => '<p>Updated Cookie Policy Test</p>',
                'privacy' => $term->privacy,
                'equality' => $term->equality,
                'terms' => $term->terms,
            ]);

        $response->assertSessionHas('success');

        $this->assertStringContainsString('Updated Cookie Policy Test', (string) $term->fresh()->cookie);
    }

    public function test_public_services_page_accessible(): void
    {
        $response = $this->get('/services');
        $response->assertStatus(200);
    }
}
