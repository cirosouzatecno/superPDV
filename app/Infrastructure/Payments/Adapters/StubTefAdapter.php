<?php

namespace App\Infrastructure\Payments\Adapters;

use App\Domain\Contracts\PaymentGatewayAdapter;

class StubTefAdapter implements PaymentGatewayAdapter
{
    public function authorize(array $payload): array
    {
        return [
            'status' => 'authorized',
            'transaction_id' => 'TEF-' . strtoupper(bin2hex(random_bytes(4))),
            'authorization_code' => strtoupper(bin2hex(random_bytes(3))),
            'payload' => $payload,
        ];
    }

    public function capture(string $transactionId, int $amountCents): array
    {
        return [
            'status' => 'captured',
            'transaction_id' => $transactionId,
            'amount_cents' => $amountCents,
        ];
    }

    public function cancel(string $transactionId, ?string $reason = null): array
    {
        return [
            'status' => 'cancelled',
            'transaction_id' => $transactionId,
            'reason' => $reason,
        ];
    }
}
