<?php

namespace App\Jobs;

use App\Models\SyncOutbox;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncOutboxJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly int $eventId)
    {
    }

    public function handle(): void
    {
        $event = SyncOutbox::find($this->eventId);
        if (!$event) {
            return;
        }

        $event->update([
            'status' => 'sent',
            'processed_at' => now(),
        ]);
    }
}
