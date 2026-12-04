<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Constants\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = getenv('ADMIN_SEED_EMAIL') ?: '';
        $password = getenv('ADMIN_SEED_PASSWORD') ?: '';
        if ($email === '' && $password === '') {
            $email = getenv('RENDER_DEMO_ADMIN_EMAIL') ?: '';
            $password = getenv('RENDER_DEMO_ADMIN_PASSWORD') ?: '';
        }
        if ($email === '' && $password === '') {
            $this->command?->info('AdminSeeder skipped. No admin credentials configured.');

            return;
        }

        $email = strtolower(trim($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 16 || strlen($password) > 72) {
            throw new RuntimeException('Admin seeding requires a valid email and a password between 16 and 72 bytes.');
        }

        $admin = User::where('email', $email)->first();
        if ($admin) {
            if (!$admin->isAdmin()) {
                throw new RuntimeException('The configured admin email belongs to a non-admin account. Use a different email.');
            }

            $this->command?->info('AdminSeeder found an existing administrator. Credentials preserved.');

            return;
        }

        $admin = new User();
        $admin->forceFill([
            'name' => 'HomeIreland Administrator',
            'email' => $email,
            'password' => Hash::make($password),
            'role' => Role::ADMIN,
            'status' => 1,
            'is_admin' => true,
            'verified' => 1,
            'email_verified_at' => now(),
        ])->save();

        $this->command?->info('AdminSeeder created a verified administrator.');
    }
}
