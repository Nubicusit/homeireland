<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use App\Services\RevolutService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\LocalDatabaseTestCase;

class BackendReliabilityTest extends LocalDatabaseTestCase
{
    public function test_advertisements_can_be_filtered_by_page_or_status_independently(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        DB::table('Adverisement')->insert([
            ['page_name' => 'Local property listings', 'status' => 1],
            ['page_name' => 'Local vehicle listings', 'status' => 0],
        ]);

        $this->actingAs($admin)->get('/admin/Advertisement_page?page_name=all')
            ->assertOk()
            ->assertViewHas('Advertisement', fn ($ads) => $ads->total() === 2);

        $this->get('/admin/Advertisement_page?page_name=Local%20property%20listings')
            ->assertOk()
            ->assertViewHas('Advertisement', fn ($ads) => $ads->pluck('page_name')->all() === ['Local property listings']);

        $this->get('/admin/Advertisement_page?status=0')
            ->assertOk()
            ->assertViewHas('Advertisement', fn ($ads) => $ads->pluck('page_name')->all() === ['Local vehicle listings']);
    }

    public function test_only_admins_can_update_advertisement_tiers(): void
    {
        $adId = DB::table('Adverisement')->insertGetId(['page_name' => 'Local listing']);
        $url = "/admin/Advertisement_update/{$adId}?type=standard";
        $data = ['duration' => 7, 'type_status' => '0', 'Standard_price' => '8.50'];

        $this->actingAs(User::factory()->create())->put($url, $data)->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->put($url, $data)->assertRedirect('/admin/Advertisement_page');

        $this->assertDatabaseHas('Adverisement', [
            'id' => $adId,
            'duration' => 7,
            'standard_status' => 0,
            'Standard_price' => 8.50,
            'featured_status' => 1,
        ]);
    }

    public function test_admin_only_routes_share_the_admin_access_check(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/ads')->assertRedirect('/login');
        $this->get('/admin/facility-management')->assertRedirect('/login');
        $this->delete('/enquiries/bulk-delete')->assertRedirect('/login');
    }

    public function test_an_admin_can_set_the_initial_enquiry_setting(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/admin/Enquiry_setting')->assertOk();
        $this->post('/admin/Enquiry_setting', ['status' => 1])->assertOk()->assertJsonPath('status', 1);
        $this->assertDatabaseHas('enquiry_setting', ['id' => 1, 'status' => 1]);
    }

    public function test_only_the_listing_owner_or_an_admin_can_delete_a_property(): void
    {
        $owner = User::factory()->create();
        $propertyId = DB::table('properties')->insertGetId(['user_id' => $owner->id, 'main_cat' => 1]);
        $url = "/panel/property-delete{$propertyId}";

        $this->actingAs(User::factory()->create())->delete($url)->assertForbidden();
        $this->assertDatabaseHas('properties', ['id' => $propertyId]);

        $this->actingAs($owner)->delete($url)->assertRedirect();
        $this->assertDatabaseMissing('properties', ['id' => $propertyId]);
    }

    public function test_an_unconfirmed_revolut_order_stays_unpaid(): void
    {
        $customer = User::factory()->create();
        $order = Order::create([
            'order_id' => 'local-revolut-order',
            'customer_id' => $customer->id,
            'token' => 'local-token',
            'amount' => 12.50,
            'currency' => 'EUR',
        ]);
        $this->mock(RevolutService::class)
            ->shouldReceive('getOrderData')
            ->with('local-revolut-order')
            ->once()
            ->andReturn(['state' => 'pending', 'currency' => 'EUR', 'amount' => 1250]);

        $this->actingAs($customer)
            ->withSession(['oid' => $order->id])
            ->get('/success-payment')
            ->assertRedirect('/failed-payment');

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'payment_status' => 0]);
    }

    public function test_revolut_completion_grants_the_paid_slots_once(): void
    {
        $publicPath = sys_get_temp_dir() . '/homeireland-payment-' . Str::uuid();
        $this->app->usePublicPath($publicPath);
        $revolut = $this->mock(RevolutService::class);
        $revolut->shouldReceive('createOrder')->with(12.3, 'EUR')->once()
            ->andReturn(['id' => 'revolut-order-id', 'token' => 'payment-token']);
        $revolut->shouldReceive('getOrderData')->with('revolut-order-id')->once()
            ->andReturn(['state' => 'completed', 'currency' => 'EUR', 'amount' => 1230]);

        $user = User::factory()->create();
        $this->actingAs($user)->withSession([
            'category' => 'slot', 'category_id' => 3, 'amount' => 10, 'vat' => 23, 'duration' => 7,
        ]);

        try {
            $this->postJson('/confirm-payment', ['price' => '1.00'])
                ->assertOk()->assertJsonPath('token', 'payment-token');

            $event = ['event' => 'ORDER_COMPLETED', 'order_id' => 'revolut-order-id'];
            $this->postJson('/payment-webhook', $event)->assertNoContent();
            $this->postJson('/payment-webhook', $event)->assertNoContent();

            $order = Order::where('order_id', 'revolut-order-id')->firstOrFail();
            $this->assertDatabaseHas('purchased_slot', [
                'user_id' => $user->id, 'slot_number' => 5, 'payment_status' => 1, 'invoice' => $order->invoice,
            ]);
            $this->assertDatabaseCount('purchased_slot', 1);
            $this->assertFileExists($publicPath . '/uploads/PDF/' . $order->invoice);
            $this->get('/success-payment')->assertRedirect(route('payment.receipt', ['order' => $order->id]));
        } finally {
            File::deleteDirectory($publicPath);
        }
    }

    public function test_paypal_uses_the_checkout_total_and_fulfils_a_verified_capture_once(): void
    {
        config(['services.paypal.client_id' => 'test-client', 'services.paypal.secret' => 'test-secret']);
        $publicPath = sys_get_temp_dir() . '/homeireland-payment-' . Str::uuid();
        $this->app->usePublicPath($publicPath);

        Http::preventStrayRequests();
        Http::fake([
            'https://api-m.sandbox.paypal.com/v1/oauth2/token' => Http::response(['access_token' => 'test-token']),
            'https://api-m.sandbox.paypal.com/v2/checkout/orders' => Http::response(['id' => 'TESTORDER'], 201),
            'https://api-m.sandbox.paypal.com/v2/checkout/orders/TESTORDER/capture' => Http::sequence()
                ->push(['status' => 'COMPLETED', 'purchase_units' => [['payments' => ['captures' => [[
                    'status' => 'COMPLETED', 'amount' => ['currency_code' => 'EUR', 'value' => '1.00'],
                ]]]]]])
                ->push(['status' => 'COMPLETED', 'purchase_units' => [['payments' => ['captures' => [[
                    'status' => 'COMPLETED', 'amount' => ['currency_code' => 'EUR', 'value' => '12.30'],
                ]]]]]]),
        ]);

        $customer = User::factory()->create();
        $listingId = DB::table('properties')->insertGetId(['user_id' => $customer->id, 'main_cat' => 1]);
        $this->actingAs($customer)->withSession([
            'category' => 'property', 'category_id' => $listingId, 'amount' => 10, 'vat' => 23, 'duration' => 7,
        ]);

        try {
            $this->postJson('/create-order', ['amount' => '1.00'])->assertCreated()->assertJsonPath('id', 'TESTORDER');
            $this->postJson('/capture-order', ['paymentId' => 'ANOTHERORDER'])->assertNotFound();
            $this->postJson('/capture-order', ['paymentId' => 'TESTORDER'])->assertConflict();
            $this->assertDatabaseHas('properties', ['id' => $listingId, 'payment_status' => 0]);

            $response = $this->postJson('/capture-order', ['paymentId' => 'TESTORDER'])->assertOk()->assertJsonPath('success', true);
            $receipt = $response->json('receipt_url');
            $this->postJson('/capture-order', ['paymentId' => 'TESTORDER'])->assertOk()->assertJsonPath('receipt_url', $receipt);

            $order = Order::where('order_id', 'TESTORDER')->firstOrFail();
            $this->assertDatabaseHas('properties', ['id' => $listingId, 'payment_status' => 1, 'invoice' => $order->invoice]);
            $this->assertDatabaseHas('customers', ['order_id' => $order->id, 'payment_status' => 1]);
            $this->assertFileExists($publicPath . '/uploads/PDF/' . $order->invoice);
            $this->get($receipt)->assertOk()->assertSee('Payment Success');

            Http::assertSent(fn ($request) => str_ends_with($request->url(), '/v2/checkout/orders')
                && $request['purchase_units'][0]['amount']['value'] === '12.30');
        } finally {
            File::deleteDirectory($publicPath);
        }
    }
}
