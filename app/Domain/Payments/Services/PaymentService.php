<?php

namespace App\Domain\Payments\Services;

use App\Domain\Contracts\PaymentGatewayAdapter;
use App\Domain\Contracts\PixProviderAdapter;
use App\Models\PaymentTransaction;

class PaymentService
{
    public function __construct(
        private readonly PaymentGatewayAdapter $tefAdapter,
        private readonly PixProviderAdapter $pixAdapter,
    ) {}

    public function authorizeTef(array $payload): PaymentTransaction
    {
        $result = $this->tefAdapter->authorize($payload);

        return PaymentTransaction::create([
            'sale_id' => $payload['sale_id'] ?? null,
            'method' => 'tef',
            'provider' => $payload['provider'] ?? 'stub',
            'status' => $result['status'] ?? 'authorized',
            'amount_cents' => $payload['amount_cents'] ?? 0,
            'external_id' => $result['transaction_id'] ?? null,
            'authorization_code' => $result['authorization_code'] ?? null,
            'payload' => $result,
            'authorized_at' => now(),
        ]);
    }

    public function createPixCharge(array $payload): array
    {
        return $this->pixAdapter->createCharge($payload);
    }
}
