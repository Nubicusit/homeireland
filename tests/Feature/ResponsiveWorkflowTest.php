<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Constants\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\LocalDatabaseTestCase;

class ResponsiveWorkflowTest extends LocalDatabaseTestCase
{
    public function test_support_chat_links_accept_messages_and_display_admin_replies(): void
    {
        $member = User::factory()->create(['role' => Role::AGENT]);
        $admin = User::factory()->create(['role' => Role::ADMIN]);
        $chatUrl = route('home', ['section' => 'chat']).'#support-chat';

        $this->actingAs($member)->get(route('myprofile'))->assertOk()->assertSee($chatUrl);
        $this->from($chatUrl)->post(route('panel.chat.store'), ['message' => ''])
            ->assertSessionHasErrors('message');

        $this->post(route('panel.chat.store'), ['message' => 'A question about my listing'])
            ->assertRedirect($chatUrl);
        $this->assertDatabaseHas('chats', ['user_id' => $member->id, 'flag' => 1, 'message' => 'A question about my listing']);

        $this->actingAs($admin)->get(route('admin.messages', $member))->assertOk()
            ->assertSee('A question about my listing');
        $this->post(route('admin.messages.reply', $member), ['message' => 'The listing is ready.'])
            ->assertRedirect(route('admin.messages', $member));

        $this->actingAs($member)->get($chatUrl)->assertOk()->assertSee('The listing is ready.');
    }

    public function test_admin_vehicle_list_includes_drafts_and_needed_listings(): void
    {
        $admin = User::factory()->create(['role' => Role::ADMIN]);
        $owner = User::factory()->create(['role' => Role::AGENT]);
        foreach ([0, 5] as $type) {
            DB::table('automobiles')->insert(['user_id' => $owner->id, 'type' => $type, 'brand' => 0, 'modal' => 0]);
        }

        $this->actingAs($admin)->get('/admin/automobiles')->assertOk()
            ->assertSee('Not set')->assertSee('Needed');
    }

    public function test_vehicle_navigation_filters_listing_type_and_seller_role(): void
    {
        $dealer = User::factory()->create(['role' => Role::AGENT]);
        $private = User::factory()->create(['role' => Role::SELLER]);
        $fixtures = [];
        foreach ([[$dealer, 1], [$private, 1], [$dealer, 2], [$dealer, 3], [$private, 4], [$private, 5]] as [$seller, $type]) {
            $fixtures[] = DB::table('automobiles')->insertGetId([
                'user_id' => $seller->id, 'type' => $type, 'brand' => 0, 'modal' => 0, 'status' => 1,
            ]);
        }
        foreach ([
            ['/filterautomobiles?main_name=1', [$fixtures[0], $fixtures[1]]],
            ['/filterautomobiles?main_name=2', [$fixtures[2]]],
            ['/filterautomobiles?main_name=3', [$fixtures[3]]],
            ['/filterautomobiles?main_name=4', [$fixtures[4], $fixtures[5]]],
            ['/filterautomobiles?seller_type=private', [$fixtures[1], $fixtures[4], $fixtures[5]]],
            ['/filterautomobiles?seller_type=dealer', [$fixtures[0], $fixtures[2], $fixtures[3]]],
            ['/filterautomobiles?main_name=1&seller_type=private', [$fixtures[1]]],
        ] as [$url, $expected]) {
            $response = $this->get($url)->assertOk();
            $this->assertEqualsCanonicalizing($expected, $response->viewData('data')->pluck('id')->all(), $url);
        }
    }
}
