<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Tests\LocalDatabaseTestCase;

class AgentPayNowTest extends LocalDatabaseTestCase
{
    public function test_agent_pay_now_renders_pay_needed_without_errors(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $property = new Property();
        $property->user_id = $agent->id;
        $property->main_cat = 9;
        $property->save();

        $response = $this->withSession([
            'last_activity' => now(),
            'property_id' => $property->id,
            'main_cat' => $property->main_cat,
        ])
            ->actingAs($agent)
            ->get('/pay_now' . $property->id);

        $response->assertStatus(200);
        $response->assertSee('Choose Your Plan');
        $response->assertDontSee('Undefined variable');
    }
}

