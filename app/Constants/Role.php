<?php

declare(strict_types=1);

namespace App\Constants;

final class Role
{
    public const ADMIN = 'admin';
    public const AGENT = 'agent';
    public const SELLER = 'pseller';
    public const USER = 'user';

    /**
     * All valid roles in the application.
     *
     * @return array<string>
     */
    public static function all(): array
    {
        return [
            self::ADMIN,
            self::AGENT,
            self::SELLER,
            self::USER,
        ];
    }

    /**
     * Display labels for each role.
     */
    public static function label(string $role): string
    {
        return match ($role) {
            self::ADMIN => 'Administrator',
            self::AGENT => 'Real Estate Agent',
            self::SELLER => 'Private Seller',
            self::USER => 'Registered User',
            default => ucfirst($role),
        };
    }
}

