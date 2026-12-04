<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\LocalDatabaseTestCase;

class DeploymentAssetUrlTest extends LocalDatabaseTestCase
{
    public function test_public_styles_use_the_https_request_host_by_default(): void
    {
        $this->get('https://homeireland-preview.example.test/')
            ->assertOk()
            ->assertSee('href="https://homeireland-preview.example.test/website/css/style.css"', false)
            ->assertSee('href="https://homeireland-preview.example.test/website/css/responsive.css"', false);
    }
}
