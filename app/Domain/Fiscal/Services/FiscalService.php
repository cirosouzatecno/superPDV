<?php

namespace App\Domain\Fiscal\Services;

use App\Domain\Contracts\FiscalGateway;
use App\Models\NfceDocument;

class FiscalService
{
    public function __construct(private readonly FiscalGateway $gateway)
    {
    }

    public function issueNfce(array $payload): NfceDocument
    {
        $document = NfceDocument::firstOrCreate(
            ['sale_id' => $payload['sale_id']],
            [
                'environment' => $payload['environment'] ?? 'homologation',
                'series' => $payload['series'] ?? '1',
                'status' => 'pending',
            ]
        );

        return $document;
    }

    public function cancelNfce(NfceDocument $document, array $payload): array
    {
        return $this->gateway->cancelNfce($payload);
    }

    public function status(NfceDocument $document): array
    {
        if (!$document->access_key) {
            return ['status' => 'pending'];
        }

        return $this->gateway->status($document->access_key);
    }
}
