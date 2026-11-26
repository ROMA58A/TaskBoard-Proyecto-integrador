<?php

namespace Tests\Feature;

use App\Models\Comercio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RegistrarTransaccionTest extends TestCase
{
    use RefreshDatabase;

    public function test_registra_transaccion_con_comision_de_tarjeta(): void
    {
        $user = User::factory()->create();
        $comercio = Comercio::factory()->create(['user_id' => $user->id]);
        Sanctum::actingAs($user);

        $this->postJson('/api/transacciones', [
            'comercio_id' => $comercio->id,
            'monto' => 100,
            'metodo' => 'tarjeta',
        ])
            ->assertCreated()
            ->assertJsonPath('data.estado', 'Iniciada');

        $this->assertDatabaseHas('transacciones', [
            'comercio_id' => $comercio->id,
            'comision' => 3.50,
        ]);
    }

    public function test_comision_fija_en_transferencia(): void
    {
        $user = User::factory()->create();
        $comercio = Comercio::factory()->create(['user_id' => $user->id]);
        Sanctum::actingAs($user);

        $this->postJson('/api/transacciones', [
            'comercio_id' => $comercio->id,
            'monto' => 100,
            'metodo' => 'transferencia',
        ])
            ->assertCreated();

        $this->assertDatabaseHas('transacciones', [
            'comercio_id' => $comercio->id,
            'comision' => 1.50,
        ]);
    }

    public function test_comision_billetera(): void
    {
        $user = User::factory()->create();
        $comercio = Comercio::factory()->create(['user_id' => $user->id]);
        Sanctum::actingAs($user);

        $this->postJson('/api/transacciones', [
            'comercio_id' => $comercio->id,
            'monto' => 100,
            'metodo' => 'billetera',
        ])
            ->assertCreated();

        $this->assertDatabaseHas('transacciones', [
            'comercio_id' => $comercio->id,
            'comision' => 2.00,
        ]);
    }

    public function test_comercio_ajeno_devuelve_404(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $comercio = Comercio::factory()->create(['user_id' => $owner->id]);
        Sanctum::actingAs($other);

        $this->postJson('/api/transacciones', [
            'comercio_id' => $comercio->id,
            'monto' => 100,
            'metodo' => 'tarjeta',
        ])
            ->assertNotFound();
    }

    public function test_datos_invalidos_devuelven_422(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/transacciones', [
            'comercio_id' => 999999,
            'monto' => -5,
            'metodo' => 'desconocido',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['comercio_id', 'monto', 'metodo']);
    }

    public function test_sin_token_devuelve_401(): void
    {
        $this->postJson('/api/transacciones', [
            'comercio_id' => 1,
            'monto' => 100,
            'metodo' => 'tarjeta',
        ])
            ->assertUnauthorized();
    }
}
