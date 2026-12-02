<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Constants\Role;
use App\Models\User;
use Tests\TestCase;

class AdminRBACTest extends TestCase
{
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_admin_dashboard(): void
    {
        $regularUser = new User([
            'id' => 99991,
            'name' => 'Regular User',
            'email' => 'regular@example.com',
            'role' => Role::USER,
            'is_admin' => 0,
        ]);

        $response = $this->actingAs($regularUser)->get('/admin');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->first();
        if (! $admin) {
            $this->markTestSkipped('Admin user not in database.');
        }

        $response = $this->withSession(['last_activity' => now()])
            ->actingAs($admin)
            ->get('/admin');

        $response->assertStatus(200);
    }

    public function test_admin_clean_urls_accessible(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->first();
        if (! $admin) {
            $this->markTestSkipped('Admin user not in database.');
        }

        $cleanUrls = [
            '/admin/Advertisement_page',
            '/admin/agents?role=user',
            '/admin/agents',
            '/admin/ads',
            '/admin/county',
        ];

        foreach ($cleanUrls as $url) {
            $response = $this->withSession(['last_activity' => now()])
                ->actingAs($admin)
                ->get($url);

            $response->assertStatus(200);
        }
    }
}
