<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Home Ireland',
                'password' => Hash::make('Admin123'),
                'phone' => '34567789',
                'whatsapp' => '3434565656',
                'code' => 0,
                'codew' => 0,
                'address' => 'ireland',
                'role' => 'admin',
                'status' => '1',
                'is_admin' => 1,
                'verified' => '1',
                'type_of_seller' => 'property',
                'email_verified_at' => now(),
            ]
        );
    }
}

