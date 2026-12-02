<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Term;
use App\Models\User;
use Tests\TestCase;

class AdminPolicyManagementTest extends TestCase
{
    protected function getAdminUser(): ?User
    {
        return User::where('email', 'admin@gmail.com')->first();
    }

    public function test_admin_can_view_cookie_policy_page(): void
    {
        $admin = $this->getAdminUser();
        if (! $admin) {
            $this->markTestSkipped('Admin user not in database.');
        }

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
        $admin = $this->getAdminUser();
        if (! $admin) {
            $this->markTestSkipped('Admin user not in database.');
        }

        $term = Term::first();
        $originalCookie = $term ? $term->cookie : '';
        $originalPrivacy = $term ? $term->privacy : '';
        $originalEquality = $term ? $term->equality : '';
        $originalTerms = $term ? $term->terms : '';

        $response = $this->withSession(['last_activity' => now()])
            ->actingAs($admin)
            ->put('/admin/cookie', [
                'cookie' => '<p>Updated Cookie Policy Test</p>',
                'privacy' => $originalPrivacy,
                'equality' => $originalEquality,
                'terms' => $originalTerms,
            ]);

        $response->assertSessionHas('success');

        if ($term) {
            $term->refresh();
            $this->assertStringContainsString('Updated Cookie Policy Test', (string) $term->cookie);
            // Restore pristine original data
            $term->update(['cookie' => $originalCookie]);
        }
    }

    public function test_public_services_page_accessible(): void
    {
        $response = $this->get('/services');
        $response->assertStatus(200);
    }
}
