<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Constants\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class RenderDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            throw new RuntimeException('Render demo data requires SQLite.');
        }

        DB::transaction(function () {
            $seller = User::firstOrCreate(
                ['email' => 'preview-seller@example.test'],
                ['name' => 'Demo Seller', 'role' => Role::SELLER, 'password' => Hash::make(Str::random(48))]
            );
            $this->seedCatalogs();

            DB::table('properties')->insertOrIgnore([
                'id' => 900001, 'main_cat' => 1, 'user_id' => $seller->id, 'county' => 'Dublin', 'city' => 'Dublin',
                'property_type' => 'Apartment', 'price' => 1400, 'status' => 1, 'payment_status' => 1,
                'subcription_type' => 2, 'description' => 'Demo apartment for Render testing.',
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('automobiles')->insertOrIgnore([
                'id' => 900001, 'user_id' => $seller->id, 'aname' => 'Cars', 'type' => 2, 'brand' => 'Demo Motors',
                'modal' => 101, 'version' => 'Demo Hatchback', 'year' => '2021', 'county' => 'Dublin', 'price' => 8500,
                'status' => 1, 'payment_status' => 1, 'subcription_type' => 9, 'description' => 'Demo car for Render testing.',
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('parking_slots')->insertOrIgnore([
                'id' => 900001, 'user_id' => $seller->id, 'name' => 'Demo Parking',
                'full_address' => 'Dublin', 'price' => '50', 'transaction_type' => 'Rent',
                'status' => 'active', 'description' => 'Demo parking for Render testing.',
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $this->createAdminIfConfigured();
        });
    }

    private function seedCatalogs(): void
    {
        DB::table('ie_counties')->insertOrIgnore(['id' => 101, 'name' => 'Dublin', 'status' => 1]);
        DB::table('main_category')->insertOrIgnore(['id' => 1, 'main_name' => 'Residential Rent']);
        DB::table('type_automobiles')->insertOrIgnore(['id' => 101, 'auto_name' => 'Cars', 'status' => 1]);
        DB::table('brand')->insertOrIgnore(['id' => 101, 'brand_name' => 'Demo Motors', 'type_id' => 101, 'status' => 1]);
        DB::table('brand_model')->insertOrIgnore([
            'id' => 101, 'brand_id' => 101, 'type_id' => 101, 'model_name' => 'Demo Hatchback', 'status' => 1,
        ]);
        DB::table('color')->insertOrIgnore(['id' => 101, 'color_name' => 'Blue', 'status' => 1]);
        DB::table('fuel_type')->insertOrIgnore(['id' => 101, 'fuel_name' => 'Petrol', 'status' => 1]);
        DB::table('body_type')->insertOrIgnore(['id' => 101, 'body_name' => 'Hatchback', 'status' => 1]);

        foreach ([
            [1, 'Featured property', 40],
            [2, 'Standard property', 25],
            [3, '5 listing slots', 40],
            [4, '10 listing slots', 60],
            [5, '15 listing slots', 80],
            [8, 'Featured vehicle', 40],
            [9, 'Standard vehicle', 25],
        ] as [$id, $name, $price]) {
            DB::table('property_subscription')->insertOrIgnore(['id' => $id, 'Name' => $name, 'Price' => $price]);
        }
    }

    private function createAdminIfConfigured(): void
    {
        $email = getenv('RENDER_DEMO_ADMIN_EMAIL') ?: '';
        $password = getenv('RENDER_DEMO_ADMIN_PASSWORD') ?: '';
        if ($email === '' && $password === '') {
            return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 16) {
            throw new RuntimeException('Set a valid demo admin email and a password of at least 16 characters.');
        }
        if (User::where('email', $email)->exists()) {
            return;
        }

        $admin = new User();
        $admin->forceFill([
            'name' => 'Demo Administrator', 'email' => $email, 'password' => Hash::make($password),
            'role' => Role::ADMIN, 'is_admin' => true, 'verified' => 1, 'email_verified_at' => now(),
        ])->save();
    }
}
