<?php

namespace App\Jobs;

use App\Domain\Contracts\FiscalGateway;
use App\Models\NfceDocument;
use App\Models\Sale;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class IssueNfceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly int $saleId)
    {
    }

    public function handle(FiscalGateway $gateway): void
    {
        $sale = Sale::find($this->saleId);
        if (!$sale) {
            return;
        }

        $document = NfceDocument::firstOrCreate(
            ['sale_id' => $sale->id],
            [
                'environment' => env('NFE_ENV', 'homologation'),
                'series' => '1',
                'status' => 'pending',
            ]
        );

        $result = $gateway->issueNfce([
            'sale_id' => $sale->id,
            'access_key' => $document->access_key,
        ]);

        $document->update([
            'status' => $result['status'] ?? 'authorized',
            'access_key' => $result['access_key'] ?? $document->access_key,
            'protocol' => $result['protocol'] ?? null,
            'authorized_at' => now(),
        ]);
    }
}
