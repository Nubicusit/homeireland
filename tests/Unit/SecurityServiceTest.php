<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Contracts\SecurityServiceInterface;
use App\Services\SecurityService;
use Tests\TestCase;

class SecurityServiceTest extends TestCase
{
    protected SecurityServiceInterface $securityService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->securityService = new SecurityService();
    }

    public function test_mask_id_formats_consistently(): void
    {
        $this->assertSame('USR-00042', $this->securityService->maskId(42, 'USR'));
        $this->assertSame('PROP-00105', $this->securityService->maskId(105, 'PROP'));
        $this->assertSame('AD-00012', $this->securityService->maskId(12, 'AD'));
        $this->assertSame('CNTY-00003', $this->securityService->maskId(3, 'CNTY'));
    }

    public function test_obfuscation_and_deobfuscation_roundtrip(): void
    {
        $originalId = 12345;
        $obfuscated = $this->securityService->obfuscateId($originalId);

        $this->assertNotEmpty($obfuscated);
        $this->assertNotSame((string) $originalId, $obfuscated);

        $recoveredId = $this->securityService->deobfuscateId($obfuscated);
        $this->assertSame($originalId, $recoveredId);
    }

    public function test_tampered_obfuscated_id_returns_null(): void
    {
        $obfuscated = $this->securityService->obfuscateId(999);
        $tampered = substr_replace($obfuscated, 'x', 0, 1);

        $this->assertNull($this->securityService->deobfuscateId($tampered));
    }

    public function test_deobfuscate_invalid_string_returns_null(): void
    {
        $this->assertNull($this->securityService->deobfuscateId('not-a-valid-token'));
        $this->assertNull($this->securityService->deobfuscateId(''));
    }
}
