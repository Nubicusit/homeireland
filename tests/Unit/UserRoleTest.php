<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Constants\Role;
use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserRoleTest extends TestCase
{
    public function test_admin_user_identified_by_is_admin(): void
    {
        $user = new User(['role' => Role::USER]);
        $user->is_admin = 1;

        $this->assertTrue($user->isAdmin());
        $this->assertTrue($user->hasRole(Role::ADMIN));
        $this->assertTrue($user->hasRole(Role::AGENT)); // Admin passes all role checks
    }

    public function test_admin_user_identified_by_role(): void
    {
        $user = new User(['role' => Role::ADMIN]);
        $user->is_admin = 0;

        $this->assertTrue($user->isAdmin());
    }

    public function test_agent_role_identification(): void
    {
        $user = new User(['role' => Role::AGENT]);
        $user->is_admin = 0;

        $this->assertTrue($user->isAgent());
        $this->assertFalse($user->isSeller());
        $this->assertFalse($user->isAdmin());
        $this->assertTrue($user->hasRole(Role::AGENT));
        $this->assertTrue($user->hasRole([Role::AGENT, Role::SELLER]));
    }

    public function test_seller_role_identification(): void
    {
        $user = new User(['role' => Role::SELLER]);
        $user->is_admin = 0;

        $this->assertTrue($user->isSeller());
        $this->assertFalse($user->isAgent());
        $this->assertTrue($user->hasRole(Role::SELLER));
        $this->assertFalse($user->hasRole(Role::AGENT));
    }

    public function test_role_labels(): void
    {
        $this->assertSame('Administrator', Role::label(Role::ADMIN));
        $this->assertSame('Real Estate Agent', Role::label(Role::AGENT));
        $this->assertSame('Private Seller', Role::label(Role::SELLER));
        $this->assertSame('Registered User', Role::label(Role::USER));
    }
}

