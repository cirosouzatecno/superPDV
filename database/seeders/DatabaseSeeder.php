<?php

namespace Database\Seeders;

    use App\Models\Store;
    use App\Models\Terminal;
    use App\Models\User;
    use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $store = Store::firstOrCreate(
            ['code' => '001'],
            ['name' => 'Loja 001', 'timezone' => 'America/Sao_Paulo', 'is_active' => true]
        );

        Terminal::firstOrCreate(
            ['uuid' => '00000000-0000-0000-0000-000000000001'],
            ['store_id' => $store->id, 'code' => 'CAIXA-01', 'name' => 'Caixa 01', 'is_active' => true]
        );

        User::factory()->create([
            'name' => 'Operador PDV',
            'username' => 'operador',
            'email' => 'operador@superpdv.local',
            'password' => Hash::make('senha123'),
            'pin' => Hash::make('1234'),
            'is_active' => true,
        ]);
    }
}
