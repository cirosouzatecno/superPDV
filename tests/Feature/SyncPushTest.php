<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SyncPushTest extends TestCase
{
    use RefreshDatabase;

    public function test_sync_push_is_idempotent(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        Sanctum::actingAs($user);

        $headers = [
            'Idempotency-Key' => 'sync-demo-1',
            'X-Terminal-UUID' => '00000000-0000-0000-0000-000000000001',
            'X-Store-ID' => '1',
        ];

        $payload = [
            'store_id' => 1,
            'terminal_uuid' => '00000000-0000-0000-0000-000000000001',
            'events' => [
                [
                    'event_uuid' => '11111111-1111-1111-1111-111111111111',
                    'event_name' => 'sale.created',
                ],
            ],
        ];

        $first = $this->postJson('/api/v1/sync/push', $payload, $headers);
        $first->assertOk();

        $second = $this->postJson('/api/v1/sync/push', $payload, $headers);
        $second->assertHeader('X-Idempotent-Replay', '1');
    }
}
