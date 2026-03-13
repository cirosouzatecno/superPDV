<?php

namespace App\Domain\Contracts;

interface PixProviderAdapter
{
    public function createCharge(array $payload): array;

    public function checkStatus(string $chargeId): array;
}
