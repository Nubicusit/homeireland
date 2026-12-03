<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Automobiles;
use App\Models\Order;
use App\Models\ParkingSlot;
use App\Models\User;
use App\Services\RevolutService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\LocalDatabaseTestCase;

class RoleWorkflowTest extends LocalDatabaseTestCase
{
    public function test_admin_reports_render_on_a_migrated_database_and_export_the_same_selection(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $agent = User::factory()->create(['role' => 'agent']);
        $seller = User::factory()->create(['role' => 'pseller']);
        $this->actingAs($admin)->get('/admin/properties_Subscription')->assertOk();
        $this->get(route('admin.report'))->assertOk()->assertSee('No orders match these filters.');

        foreach ([[$agent, 15, 'AGENT-ORDER'], [$seller, 25, 'SELLER-ORDER']] as [$user, $amount, $order]) {
            DB::table('orders')->insert([
                'token' => $order,
                'customer_id' => $user->id,
                'unique_id' => 'INVOICE-'.$order,
                'amount' => $amount,
                'order_id' => $order,
                'created_at' => '2026-11-02 12:00:00',
            ]);
        }

        $filters = ['role' => 'agent', 'start_date' => '2026-11-01', 'end_date' => '2026-11-30'];
        $this->get(route('admin.report', $filters))->assertOk()
            ->assertSee('AGENT-ORDER')->assertDontSee('SELLER-ORDER')
            ->assertViewHas('totalAmount', 15);
        $this->get(route('admin.export_report', $filters))->assertOk()
            ->assertDownload('user_report.pdf')->assertHeader('content-type', 'application/pdf');
    }

    public function test_slot_checkout_handles_empty_and_sparse_plan_catalogs(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'agent']))
            ->get('/myslots')->assertOk()->assertSee('Slot plans are currently unavailable.');

        DB::table('property_subscription')->insert(['id' => 4, 'Name' => 'Ten slots', 'Price' => 60, 'duration' => 45]);
        $this->get('/myslots')->assertOk()->assertSee('10 slots')->assertDontSee('15 slots');
        $this->get(route('contact', ['slot' => 4]))->assertOk()
            ->assertSessionHas('category', 'slot')->assertSessionHas('amount', 60);
    }

    public function test_agent_can_complete_vehicle_steps_and_a_retry_uses_the_same_purchased_slot(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        DB::table('purchased_slot')->insert([
            'user_id' => $agent->id,
            'subscription_id' => 3,
            'slot_number' => 2,
            'used_slot' => 0,
            'payment_status' => 1,
            'invoice' => 'Agent fixture',
        ]);

        $this->actingAs($agent)->get('/panel/add-automobiles')->assertRedirect(route('Auto_Location'));
        $this->get(route('Auto_Location'))->assertOk();
        $this->post(route('Auto_store'), ['no' => 2, 'county' => 'Dublin', 'location_show' => '1'])
            ->assertOk()->assertViewIs('panel.automobile.details');
        $vehicle = Automobiles::where('user_id', $agent->id)->sole();
        $this->post(route('Auto_store'), ['no' => 3, 'name' => 'Car', 'brand' => 'Toyota'])
            ->assertOk()->assertViewIs('panel.automobile.description');
        $this->post(route('Auto_store'), ['no' => 4, 'description' => 'A local test listing'])
            ->assertOk()->assertViewIs('panel.automobile.media');
        $this->assertDatabaseHas('purchased_slot', ['user_id' => $agent->id, 'used_slot' => 0]);

        $this->post(route('Auto_media_store'))->assertRedirect(route('Automobiles'));
        $this->post(route('Auto_media_store'))->assertRedirect(route('Automobiles'));
        $this->assertDatabaseHas('purchased_slot', ['user_id' => $agent->id, 'used_slot' => 1, 'status' => 1]);
        $this->assertDatabaseHas('automobiles', [
            'id' => $vehicle->id, 'brand' => 'Toyota', 'location_disp_flag' => 1, 'payment_status' => 1,
        ]);
        $editRoute = route('Auto_Location', ['edit_id' => $vehicle->id]);
        $this->get('/panel/edit-automobiles/'.$vehicle->id)->assertRedirect($editRoute);
        $this->get($editRoute)->assertOk();
    }

    public function test_seller_can_select_an_automobile_plan_at_checkout(): void
    {
        $seller = User::factory()->create(['role' => 'pseller']);
        DB::table('property_subscription')->insert(['id' => 8, 'Name' => 'Featured vehicle', 'Price' => 40]);
        $this->actingAs($seller)->get('/panel/add-automobiles')->assertRedirect(route('Auto_Location'));
        $this->post(route('Auto_store'), ['no' => 2, 'county' => 'Dublin'])->assertOk();
        $this->post(route('Auto_media_store'))->assertOk()->assertViewIs('panel.automobile.plan_auto');
        $this->get(route('contact', ['slot' => 8]))->assertOk()
            ->assertSessionHas('category', 'automobiles')->assertSessionHas('amount', 40);

        $publicPath = sys_get_temp_dir().'/homeireland-vehicle-checkout-'.Str::uuid();
        $this->app->usePublicPath($publicPath);
        $revolut = $this->mock(RevolutService::class);
        $revolut->shouldReceive('createOrder')->with(40.0, 'EUR')->once()
            ->andReturn(['id' => 'vehicle-order', 'token' => 'vehicle-payment-token']);
        $revolut->shouldReceive('getOrderData')->with('vehicle-order')->once()
            ->andReturn(['state' => 'completed', 'currency' => 'EUR', 'amount' => 4000]);

        try {
            $this->postJson('/confirm-payment')->assertOk()->assertJsonPath('token', 'vehicle-payment-token');
            $event = ['event' => 'ORDER_COMPLETED', 'order_id' => 'vehicle-order'];
            $this->postJson('/payment-webhook', $event)->assertNoContent();
            $this->postJson('/payment-webhook', $event)->assertNoContent();
            $order = Order::where('order_id', 'vehicle-order')->sole();
            $this->assertDatabaseHas('automobiles', [
                'id' => $order->category_id, 'payment_status' => 1, 'invoice' => $order->invoice,
            ]);
            $this->assertFileExists($publicPath.'/uploads/PDF/'.$order->invoice);
        } finally {
            File::deleteDirectory($publicPath);
        }
    }

    public function test_parking_form_creates_distinct_listings_and_preserves_media_and_status_when_editing(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user)->get('/panel/add-slots')->assertOk();

        $listImage = UploadedFile::fake()->image('listing.png');
        $banner = UploadedFile::fake()->image('banner.png');
        $listPath = public_path('uploads/slots/'.$listImage->hashName());
        $bannerPath = public_path('uploads/slots/'.$banner->hashName());
        try {
            $fields = [
                'property_type' => 'For Cars', 'transaction_type' => 'Rent', 'province' => 'Leinster',
                'street' => 'Example Street', 'address' => 'Example Street, Dublin',
                'description' => 'Covered parking', 'price' => '50',
            ];
            $this->post(route('store-slots'), $fields + ['list_image' => $listImage, 'banner_image' => $banner])
                ->assertSessionHasNoErrors()->assertRedirect();
            $slot = ParkingSlot::where('user_id', $user->id)->sole();
            $this->assertFileExists($listPath);
            $this->assertFileExists($bannerPath);
            $this->assertSame('Covered parking', $slot->description);
            $this->assertSame('Example Street, Dublin', $slot->full_address);
            $slot->status = 'active';
            $slot->save();

            $this->post(route('store-slots'), ['slot_id' => $slot->id, 'price' => '55'])
                ->assertRedirect('/panel/edit-slots/'.$slot->id);
            $this->get('/panel/edit-slots/'.$slot->id)->assertOk()->assertSee($slot->image);
            $this->assertDatabaseHas('parking_slots', [
                'id' => $slot->id, 'status' => 'active', 'price' => '55',
                'image' => $slot->image, 'banner_image' => $slot->banner_image,
            ]);

            $this->post(route('store-slots'), $fields)->assertRedirect();
            $this->assertCount(2, ParkingSlot::where('user_id', $user->id)->distinct()->pluck('unique_id'));
        } finally {
            foreach ([$listPath, $bannerPath] as $path) {
                if (is_file($path)) {
                    unlink($path);
                }
            }
        }
    }

    public function test_user_can_update_a_profile_and_sees_duplicate_email_feedback(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $existing = User::factory()->create();
        $this->actingAs($user)->from(route('myprofile'))->post(route('myprofile_store'), [
            'name' => 'Updated Name', 'email' => $existing->email,
        ])->assertRedirect(route('myprofile'))->assertSessionHasErrors('email');
        $this->get(route('myprofile'))->assertOk()->assertSee('The email has already been taken.');

        $this->from(route('myprofile'))->post(route('myprofile_store'), [
            'name' => 'Updated Name', 'email' => $user->email, 'phone' => '123456789', 'code' => '+353',
        ])->assertRedirect(route('myprofile'))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Updated Name', 'role' => 'user']);
    }

    public function test_deactivated_account_is_signed_out_and_cannot_sign_back_in(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user)->post(route('myprofile_store'), ['action' => 'delete'])->assertRedirect('/');
        $this->assertGuest();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'status' => '0']);
        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
