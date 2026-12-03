<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Sanctum;
use ReflectionClass;
use Tests\LocalDatabaseTestCase;

class BackendRouteAndScheduleTest extends LocalDatabaseTestCase
{
    public function test_registered_controller_routes_resolve_to_public_methods(): void
    {
        $actions = [];
        foreach (Route::getRoutes() as $route) {
            $controller = $route->getControllerClass();
            if (!$controller) {
                continue;
            }
            $method = str_contains($route->getActionName(), '@') ? $route->getActionMethod() : '__invoke';
            $actions[$controller][$method] = $route->uri();
        }

        $this->assertNotEmpty($actions);
        foreach ($actions as $controller => $methods) {
            $this->assertTrue(class_exists($controller), $controller);
            $reflection = new ReflectionClass($controller);
            foreach ($methods as $method => $uri) {
                $this->assertTrue($reflection->hasMethod($method), "{$controller}@{$method} for {$uri}");
                $this->assertTrue($reflection->getMethod($method)->isPublic(), "{$controller}@{$method} for {$uri}");
            }
        }
    }

    public function test_scheduled_cleanup_marks_only_old_unpaid_created_orders(): void
    {
        $owner = User::factory()->create();
        $this->travelTo(now()->startOfMinute());
        foreach ([
            ['OLD', 'CREATED', 0, now()->subDays(4)],
            ['RECENT', 'CREATED', 0, now()->subDays(4)->addMinute()],
            ['PAID', 'ORDER_COMPLETED', 1, now()->subDays(5)],
            ['CANCELLED', 'CANCELLED', 0, now()->subDays(5)],
        ] as [$code, $state, $paid, $created]) {
            DB::table('orders')->insert([
                'customer_id' => $owner->id, 'order_id' => $code, 'token' => $code,
                'state' => $state, 'payment_status' => $paid, 'amount' => 10, 'created_at' => $created,
            ]);
        }

        $this->artisan('schedule:run')->assertSuccessful();

        $this->assertSame([
            'CANCELLED' => 'CANCELLED',
            'OLD' => 'STALE',
            'PAID' => 'ORDER_COMPLETED',
            'RECENT' => 'CREATED',
        ], DB::table('orders')->orderBy('order_id')->pluck('state', 'order_id')->all());
    }

    public function test_public_and_authenticated_api_responses(): void
    {
        $this->getJson('/api/bookings')->assertOk()->assertExactJson(['message' => 'Bookings API']);
        $this->getJson('/api/user')->assertUnauthorized();
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $this->getJson('/api/user')->assertOk()->assertJsonPath('id', $user->id)
            ->assertJsonMissingPath('password');
    }

    public function test_administrator_can_create_edit_and_remove_a_facility(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = DB::table('main_category')->insertGetId(['main_name' => 'Residential']);
        $base = '/admin/facility-management';
        $this->actingAs($admin);
        $this->from($base.'/create')->post($base.'/store', ['name' => 'Fixture Facility'])
            ->assertRedirect($base.'/create')->assertSessionHasErrors('category_ids');
        $this->post($base.'/store', [
            'name' => 'Fixture Facility', 'description' => 'Local fixture', 'category_ids' => [$category],
            'subcategories' => ['House'],
        ])->assertRedirect($base)->assertSessionHasNoErrors();
        $facility = DB::table('facilities')->where('name', 'Fixture Facility')->sole();
        $this->get($base.'/edit/'.$facility->id)->assertOk()->assertSee('Fixture Facility');
        $this->post($base.'/update/'.$facility->id, [
            'name' => 'Updated Facility', 'description' => 'Updated fixture', 'category_ids' => [$category],
            'subcategories' => ['Apartment'],
        ])->assertRedirect($base);
        $this->assertDatabaseHas('facilities', ['id' => $facility->id, 'name' => 'Updated Facility', 'subcategories' => 'Apartment']);
        $this->from($base)->get($base.'/delete/'.$facility->id)->assertRedirect($base);
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }
}
