<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\SecurityServiceInterface;

class SecurityService implements SecurityServiceInterface
{
    /**
     * Format a display reference code to avoid exposing raw sequential primary keys on screen.
     * E.g. 42 with prefix 'USR' becomes 'USR-00042'.
     */
    public function maskId(int|string|null $id, string $prefix = 'REF'): string
    {
        if (empty($id)) {
            return 'N/A';
        }
        return sprintf('%s-%05d', strtoupper($prefix), (int) $id);
    }

    /**
     * Obfuscate a raw sequential integer ID into a safe, tamper-proof URL token.
     */
    public function obfuscateId(int|string|null $id): string
    {
        if (empty($id)) {
            return '';
        }

        $num = (int) $id;
        $appKey = (string) config('app.key', 'homeireland_secret_key');
        $keyHash = md5($appKey);
        
        // Multiplier + XOR masking
        $salt = hexdec(substr($keyHash, 0, 6));
        $obfuscated = ($num * 104729) ^ $salt;
        
        // Checksum to prevent tampering
        $checksum = substr(hash_hmac('sha256', (string) $num, $appKey), 0, 6);

        $payload = $obfuscated . '.' . $checksum;
        return rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
    }

    /**
     * Safely deobfuscate an ID token back to its original integer ID.
     * Gracefully accepts raw integers as well for backwards compatibility.
     */
    public function deobfuscateId(int|string|null $token): ?int
    {
        if ($token === null || $token === '') {
            return null;
        }

        // If numeric integer passed directly, return it
        if (is_numeric($token)) {
            return (int) $token;
        }

        try {
            $appKey = (string) config('app.key', 'homeireland_secret_key');
            $decoded = base64_decode(strtr((string) $token, '-_', '+/'));
            if (!$decoded || !str_contains($decoded, '.')) {
                return null;
            }

            [$obfuscatedStr, $checksum] = explode('.', $decoded, 2);
            $keyHash = md5($appKey);
            $salt = hexdec(substr($keyHash, 0, 6));

            $obfuscated = (int) $obfuscatedStr;
            $unmasked = $obfuscated ^ $salt;

            if ($unmasked % 104729 !== 0) {
                return null;
            }

            $num = (int) ($unmasked / 104729);
            if ($num <= 0) {
                return null;
            }

            $expectedChecksum = substr(hash_hmac('sha256', (string) $num, $appKey), 0, 6);
            if (hash_equals($expectedChecksum, $checksum)) {
                return $num;
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
    }
}
