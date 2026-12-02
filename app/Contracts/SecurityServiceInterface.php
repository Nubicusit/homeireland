<?php

declare(strict_types=1);

namespace App\Contracts;

interface SecurityServiceInterface
{
    /**
     * Format a display reference code to avoid exposing raw sequential primary keys on screen.
     * E.g. 42 with prefix 'USR' becomes 'USR-00042'.
     */
    public function maskId(int|string|null $id, string $prefix = 'REF'): string;

    /**
     * Obfuscate a raw sequential integer ID into a safe, tamper-proof URL token.
     */
    public function obfuscateId(int|string|null $id): string;

    /**
     * Safely deobfuscate an ID token back to its original integer ID.
     * Gracefully accepts raw integers as well for backwards compatibility.
     */
    public function deobfuscateId(int|string|null $token): ?int;
}
