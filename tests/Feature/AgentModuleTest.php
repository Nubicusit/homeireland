<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AgentModuleTest extends TestCase
{
    public function test_agents_page(): void
    {
        $user = User::first();
        if (! $user) {
            $this->markTestSkipped('No user found in database.');
        }

        $response = $this->withSession(['last_activity' => now()])
            ->actingAs($user)
            ->get('/display_property');

        $this->assertContains($response->getStatusCode(), [200, 302]);
    }
}
