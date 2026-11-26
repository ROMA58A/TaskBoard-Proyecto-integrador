<?php

namespace Tests\Feature;

use App\Models\Comercio;
use App\Models\Transaccion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class Semana16MaintenanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_mt013_rejects_invalid_state_and_preserves_valid_filters(): void
    {
        [$ana, $cafe] = $this->createOwnerAndCommerce('Ana');

        Transaccion::create([
            'comercio_id' => $cafe->id,
            'monto' => 45,
            'cliente_nombre' => 'Maria',
            'estado' => 'Completada',
        ]);

        Sanctum::actingAs($ana);

        $this->getJson('/api/transacciones?estado=Pagada')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('estado');

        $this->getJson('/api/transacciones?estado=Completada')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/transacciones')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_mt014_filters_amounts_and_keeps_existing_filters(): void
    {
        [$ana, $cafe] = $this->createOwnerAndCommerce('Ana');

        Transaccion::create([
            'comercio_id' => $cafe->id,
            'monto' => 25,
            'cliente_nombre' => 'Uno',
            'estado' => 'Completada',
        ]);
        Transaccion::create([
            'comercio_id' => $cafe->id,
            'monto' => 80,
            'cliente_nombre' => 'Dos',
            'estado' => 'Completada',
        ]);

        Sanctum::actingAs($ana);

        $this->getJson('/api/transacciones/filtrar?monto_min=20')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/transacciones/filtrar?monto_max=100')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/transacciones/filtrar?monto_min=50&monto_max=10')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('monto_max');

        $this->getJson('/api/transacciones/filtrar?monto_min=-5')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('monto_min');

        $this->getJson('/api/transacciones/filtrar?monto_min=abc')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('monto_min');

        $this->getJson('/api/transacciones/filtrar?estado=Completada&monto_min=20')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_filters_transactions_by_authenticated_owner(): void
    {
        [$ana, $cafeAna] = $this->createOwnerAndCommerce('Ana');
        [$carlos, $cafeCarlos] = $this->createOwnerAndCommerce('Carlos');

        Transaccion::create([
            'comercio_id' => $cafeAna->id,
            'monto' => 30,
            'cliente_nombre' => 'Ana Cliente',
            'estado' => 'Completada',
        ]);
        Transaccion::create([
            'comercio_id' => $cafeCarlos->id,
            'monto' => 60,
            'cliente_nombre' => 'Carlos Cliente',
            'estado' => 'Completada',
        ]);

        Sanctum::actingAs($ana);
        $this->getJson('/api/transacciones/filtrar?estado=Completada')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.cliente', 'Ana Cliente');

        Sanctum::actingAs($carlos);
        $this->getJson('/api/transacciones/filtrar?estado=Completada')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.cliente', 'Carlos Cliente');
    }

    private function createOwnerAndCommerce(string $name): array
    {
        $user = User::factory()->create(['name' => $name]);
        $commerce = Comercio::create([
            'user_id' => $user->id,
            'nombre_comercio' => $name . ' Comercio',
            'rubro' => 'Prueba',
        ]);

        return [$user, $commerce];
    }
}
