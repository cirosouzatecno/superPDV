<?php

namespace Tests\Feature;

use App\Models\CashRegisterSession;
use App\Models\Sale;
use App\Models\Store;
use App\Models\Terminal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SaleFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_and_finalize_sale(): void
    {
        $store = Store::create(['code' => '001', 'name' => 'Loja 001']);
        $terminal = Terminal::create(['store_id' => $store->id, 'uuid' => fake()->uuid, 'code' => 'C1', 'name' => 'Caixa 1']);
        $user = User::create([
            'name' => 'Operador',
            'email' => 'operador@example.com',
            'password' => Hash::make('senha123'),
            'is_active' => true,
        ]);

        $session = CashRegisterSession::create([
            'store_id' => $store->id,
            'terminal_id' => $terminal->id,
            'opened_by' => $user->id,
            'opened_at' => now(),
            'status' => 'open',
        ]);

        Sanctum::actingAs($user);

        $headers = [
            'X-Terminal-UUID' => $terminal->uuid,
            'X-Store-ID' => (string) $store->id,
            'X-Terminal-ID' => (string) $terminal->id,
        ];

        $response = $this->postJson('/api/v1/pos/sales', [
            'store_id' => $store->id,
            'terminal_id' => $terminal->id,
            'cash_register_session_id' => $session->id,
            'operator_id' => $user->id,
            'subtotal_cents' => 1000,
            'total_cents' => 1000,
            'total_items' => 1,
        ], $headers);

        $response->assertCreated();

        $saleId = $response->json('data.id');
        $sale = Sale::find($saleId);
        $this->assertNotNull($sale);

        $finalize = $this->postJson("/api/v1/pos/sales/{$saleId}/finalize", [
            'total_cents' => 1000,
            'payments' => [
                ['method' => 'cash', 'amount_cents' => 1000],
            ],
            'items' => [],
        ], $headers);

        $finalize->assertOk();
    }
}
