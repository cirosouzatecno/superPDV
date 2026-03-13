<?php

namespace App\Jobs;

use App\Infrastructure\Printing\PrinterService;
use App\Models\Sale;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PrintReceiptJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly int $saleId)
    {
    }

    public function handle(PrinterService $printer): void
    {
        if (app()->environment('testing')) {
            return;
        }

        $sale = Sale::find($this->saleId);
        if (!$sale) {
            return;
        }

        $payload = sprintf(
            "SALE %s\nTOTAL: %s\nDATE: %s",
            $sale->sale_number,
            number_format($sale->total_cents / 100, 2, '.', ''),
            $sale->sold_at?->toDateTimeString()
        );

        $printer->printReceipt($payload);
    }
}
