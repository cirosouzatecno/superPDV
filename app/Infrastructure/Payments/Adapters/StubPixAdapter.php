<?php

namespace App\Infrastructure\Payments\Adapters;

use App\Domain\Contracts\PixProviderAdapter;

class StubPixAdapter implements PixProviderAdapter
{
    public function createCharge(array $payload): array
    {
        return [
            'status' => 'pending',
            'charge_id' => 'PIX-' . strtoupper(bin2hex(random_bytes(4))),
            'qr_code' => '000201010212' . strtoupper(bin2hex(random_bytes(6))),
            'payload' => $payload,
        ];
    }

    public function checkStatus(string $chargeId): array
    {
        return [
            'status' => 'pending',
            'charge_id' => $chargeId,
        ];
    }
}
