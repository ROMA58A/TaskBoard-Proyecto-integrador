<?php

namespace Tests\Feature;

use App\Models\Comercio;
use App\Models\Transaccion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ActualizarTransaccionTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_change_initial_state(): void
    {
        [$owner, $transaccion] = $this->createOwnedTransaction();
        Sanctum::actingAs($owner);

        $this->putJson("/api/transacciones/{$transaccion->id}", [
            'estado' => 'Completada',
        ])
            ->assertOk()
            ->assertJsonPath('data.estado', 'Completada');
    }

    public function test_closed_transaction_returns_422(): void
    {
        [$owner, $transaccion] = $this->createOwnedTransaction();
        $transaccion->update(['estado' => 'Completada']);
        Sanctum::actingAs($owner);

        $this->putJson("/api/transacciones/{$transaccion->id}", [
            'estado' => 'Fallida',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('estado');
    }

    public function test_other_owner_returns_404(): void
    {
        [$owner, $transaccion] = $this->createOwnedTransaction();
        Sanctum::actingAs(User::factory()->create());

        $this->putJson("/api/transacciones/{$transaccion->id}", [
            'estado' => 'Completada',
        ])
            ->assertNotFound();
    }

    private function createOwnedTransaction(): array
    {
        $owner = User::factory()->create();
        $comercio = Comercio::factory()->create(['user_id' => $owner->id]);
        $transaccion = Transaccion::create([
            'comercio_id' => $comercio->id,
            'monto' => 100,
            'cliente_nombre' => 'Cliente prueba',
            'metodo' => 'tarjeta',
            'comision' => 3.50,
            'estado' => 'Iniciada',
        ]);
        $this->assertNotNull($transaccion->comercio_id);
        $this->assertDatabaseHas('comercios', [
            'id' => $comercio->id,
            'user_id' => $owner->id,
        ]);
        $this->assertDatabaseHas('transacciones', [
            'id' => $transaccion->id,
            'comercio_id' => $comercio->id,
        ]);

        return [$owner, $transaccion];
    }
}
