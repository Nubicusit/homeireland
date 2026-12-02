<?php

declare(strict_types=1);

namespace App\Contracts;

interface EnquiryServiceInterface
{
    public function storePropertyEnquiry(array $data): bool;

    public function storeContactEnquiry(array $data): bool;
}
