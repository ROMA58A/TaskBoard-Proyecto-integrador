<?php

use App\Http\Controllers\Api\TransaccionApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/transacciones/filtrar', [TransaccionApiController::class, 'filtrar']);
    Route::apiResource('transacciones', TransaccionApiController::class)
        ->only(['index', 'store', 'update'])
        ->names([
            'index' => 'api.transacciones.index',
            'store' => 'api.transacciones.store',
            'update' => 'api.transacciones.update',
        ]);
});
