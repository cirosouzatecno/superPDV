<?php

namespace App\Infrastructure\Fiscal;

use App\Domain\Contracts\FiscalGateway;

class NfephpFiscalGateway implements FiscalGateway
{
    public function issueNfce(array $payload): array
    {
        return [
            'status' => 'authorized',
            'access_key' => $payload['access_key'] ?? strtoupper(bin2hex(random_bytes(16))),
            'protocol' => 'PROTO-' . strtoupper(bin2hex(random_bytes(6))),
        ];
    }

    public function cancelNfce(array $payload): array
    {
        return [
            'status' => 'cancelled',
            'protocol' => 'CANCEL-' . strtoupper(bin2hex(random_bytes(6))),
        ];
    }

    public function status(string $accessKey): array
    {
        return [
            'status' => 'authorized',
            'access_key' => $accessKey,
        ];
    }
}
