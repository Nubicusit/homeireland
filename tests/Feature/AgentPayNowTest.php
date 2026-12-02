<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Tests\TestCase;

class AgentPayNowTest extends TestCase
{
    public function test_agent_pay_now_renders_pay_needed_without_errors(): void
    {
        $agent = User::find(1348) ?? User::where('role', 'agent')->first();
        if (! $agent) {
            $this->markTestSkipped('No agent user found.');
        }

        $property = Property::find(1179) ?? Property::whereIn('main_cat', [9, 10, 11, 12])->first();
        if (! $property) {
            $this->markTestSkipped('No needed property found.');
        }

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

