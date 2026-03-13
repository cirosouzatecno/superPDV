<?php

namespace App\Jobs;

use App\Models\DigitalReceipt;
use App\Models\WhatsappDispatch;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWhatsappReceiptJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly int $receiptId)
    {
    }

    public function handle(): void
    {
        $receipt = DigitalReceipt::find($this->receiptId);
        if (!$receipt) {
            return;
        }

        $dispatch = WhatsappDispatch::create([
            'sale_id' => $receipt->sale_id,
            'digital_receipt_id' => $receipt->id,
            'phone' => $receipt->customer_phone ?? '',
            'provider' => 'meta_cloud_api',
            'status' => 'sent',
            'external_message_id' => 'WPP-' . strtoupper(bin2hex(random_bytes(5))),
            'payload' => ['receipt_id' => $receipt->id],
            'queued_at' => now(),
            'sent_at' => now(),
        ]);

        $receipt->update([
            'status' => 'sent',
            'provider_message_id' => $dispatch->external_message_id,
            'sent_at' => now(),
        ]);
    }
}
