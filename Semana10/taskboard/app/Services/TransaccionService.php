<?php

namespace App\Services;

use App\Enums\EstadoTransaccion;
use App\Models\Comercio;
use App\Models\Transaccion;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class TransaccionService
{
    public function __construct(private CalculadoraComision $calculadora)
    {
    }

    public function registrar(User $usuario, array $datos): Transaccion
    {
        $comercio = $usuario->comercios()->findOrFail($datos['comercio_id']);
        $comision = $this->calculadora->calcular($datos['metodo'], (float) $datos['monto']);

        $transaccion = DB::transaction(function () use ($comercio, $datos, $comision) {
            $transaccion = $comercio->transacciones()->create([
                'monto' => $datos['monto'],
                'metodo' => $datos['metodo'],
                'comision' => $comision,
                'cliente_nombre' => $datos['cliente_nombre'] ?? 'Cliente API',
                'estado' => EstadoTransaccion::Iniciada,
            ]);

            $transaccion->eventos()->create([
                'tipo_evento' => 'creada',
                'detalle' => 'Registro creado mediante API',
            ]);

            return $transaccion;
        });

        Log::info("Transacción {$transaccion->id}: registrada");

        return $transaccion;
    }

    public function cambiarEstado(User $usuario, Transaccion|string $transaccion, string $nuevo): Transaccion
    {
        if (is_string($transaccion) || is_int($transaccion)) {
            $transaccion = Transaccion::findOrFail($transaccion);
        }

        $pertenece = Comercio::query()
            ->whereKey($transaccion->comercio_id)
            ->where('user_id', $usuario->id)
            ->exists();


        if (!$pertenece) {
            throw new ModelNotFoundException();
        }

        if ($transaccion->estado !== EstadoTransaccion::Iniciada) {
            throw ValidationException::withMessages([
                'estado' => ['La transacción ya fue cerrada'],
            ]);
        }

        $anterior = $transaccion->estado;

        $transaccion = DB::transaction(function () use ($transaccion, $nuevo, $anterior) {
            $transaccion->update(['estado' => $nuevo]);
            $transaccion->eventos()->create([
                'tipo_evento' => 'cambio_estado',
                'detalle' => "{$anterior->value} -> {$nuevo}",
            ]);

            return $transaccion->fresh();
        });

        Log::info("Transacción {$transaccion->id}: {$anterior->value} -> {$nuevo}");

        return $transaccion;
    }
}
