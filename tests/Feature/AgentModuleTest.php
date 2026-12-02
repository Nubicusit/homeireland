<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Tests\LocalDatabaseTestCase;

class AgentModuleTest extends LocalDatabaseTestCase
{
    public function test_agents_page(): void
    {
        $user = User::factory()->create(['role' => 'agent']);

        $response = $this->withSession(['last_activity' => now()])
            ->actingAs($user)
            ->get('/display_property');

        $response->assertOk();
    }
}
