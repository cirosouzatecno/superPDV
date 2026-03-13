<?php

namespace App\Domain\Sync\Services;

use App\Models\SyncConflict;
use App\Models\SyncInbox;
use App\Models\SyncOutbox;
use Illuminate\Support\Collection;

class SyncService
{
    public function push(array $payload): Collection
    {
        $accepted = collect();

        foreach ($payload['events'] ?? [] as $event) {
            $inbox = SyncInbox::firstOrCreate(
                ['event_uuid' => $event['event_uuid']],
                [
                    'store_id' => $payload['store_id'] ?? null,
                    'terminal_uuid' => $payload['terminal_uuid'] ?? null,
                    'event_name' => $event['event_name'] ?? 'unknown',
                    'payload' => $event,
                    'status' => 'pending',
                ]
            );

            $accepted->push($inbox);
        }

        return $accepted;
    }

    public function pull(int $storeId, ?string $terminalUuid = null): Collection
    {
        return SyncOutbox::query()
            ->where('store_id', $storeId)
            ->where('status', 'pending')
            ->orderBy('available_at')
            ->limit(200)
            ->get();
    }

    public function ack(array $payload): int
    {
        $count = 0;

        foreach ($payload['event_ids'] ?? [] as $eventId) {
            $updated = SyncOutbox::query()
                ->whereKey($eventId)
                ->update(['status' => 'acknowledged']);

            $count += $updated;
        }

        return $count;
    }

    public function registerConflict(SyncInbox $inbox, string $reason, array $payload): SyncConflict
    {
        return SyncConflict::create([
            'sync_inbox_id' => $inbox->id,
            'aggregate_type' => $payload['aggregate_type'] ?? 'unknown',
            'aggregate_id' => $payload['aggregate_id'] ?? 'unknown',
            'reason' => $reason,
            'payload' => $payload,
        ]);
    }
}
