<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransaccionRequest;
use App\Http\Requests\UpdateTransaccionRequest;
use App\Http\Resources\TransaccionResource;
use App\Models\Transaccion;
use App\Services\TransaccionService;
use App\Enums\EstadoTransaccion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransaccionApiController extends Controller
{
    public function __construct(private TransaccionService $servicio)
    {
    }

    public function store(StoreTransaccionRequest $request)
    {
        $transaccion = $this->servicio->registrar($request->user(), $request->validated());

        return (new TransaccionResource($transaccion))->response()->setStatusCode(201);
    }

    public function update(UpdateTransaccionRequest $request, string $transaccion)
    {
        $transaccion = $this->servicio->cambiarEstado(
            $request->user(),
            $transaccion,
            $request->validated('estado')
        );

        return new TransaccionResource($transaccion);
    }

    public function index(Request $request)
    {
        $datos = $request->validate([
            'estado' => ['nullable', Rule::enum(EstadoTransaccion::class)],
        ]);

        $query = $this->baseQuery($request);

        if (!empty($datos['estado'])) {
            $query->where('estado', $datos['estado']);
        }

        return TransaccionResource::collection($query->get());
    }

    public function filtrar(Request $request)
    {
        $datos = $request->validate([
            'estado' => ['nullable', Rule::enum(EstadoTransaccion::class)],
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
            'monto_min' => ['nullable', 'numeric', 'min:0'],
            'monto_max' => ['nullable', 'numeric', 'min:0',
                Rule::when($request->filled('monto_min'), ['gte:monto_min'])],
        ]);

        $query = $this->baseQuery($request);

        if (!empty($datos['estado'])) {
            $query->where('estado', $datos['estado']);
        }
        if (!empty($datos['desde'])) {
            $query->whereDate('created_at', '>=', $datos['desde']);
        }
        if (!empty($datos['hasta'])) {
            $query->whereDate('created_at', '<=', $datos['hasta']);
        }
        if (isset($datos['monto_min'])) {
            $query->where('monto', '>=', $datos['monto_min']);
        }
        if (isset($datos['monto_max'])) {
            $query->where('monto', '<=', $datos['monto_max']);
        }

        return TransaccionResource::collection($query->latest('created_at')->get());
    }

    private function baseQuery(Request $request)
    {
        return Transaccion::query()
            ->whereHas('comercio', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->with('comercio');
    }
}
