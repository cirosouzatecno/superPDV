<?php

namespace App\Domain\Contracts;

interface PaymentGatewayAdapter
{
    public function authorize(array $payload): array;

    public function capture(string $transactionId, int $amountCents): array;

    public function cancel(string $transactionId, ?string $reason = null): array;
}
