<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\EmpresaController;
use App\Http\Controllers\Api\V1\FinanceiroController;
use App\Http\Controllers\Api\V1\OrcamentoController;
use App\Http\Controllers\Api\V1\PassageiroController;
use App\Http\Controllers\Api\V1\ViagemController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:login');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);

        Route::get('/dashboard', DashboardController::class);

        Route::apiResource('empresas', EmpresaController::class);
        Route::apiResource('passageiros', PassageiroController::class);
        Route::apiResource('orcamentos', OrcamentoController::class);
        Route::apiResource('viagens', ViagemController::class)->only(['index', 'store', 'show'])->parameters([
            'viagens' => 'viagem',
        ]);

        Route::post('/viagens/{viagem}/analisar', [ViagemController::class, 'analisar']);
        Route::post('/viagens/{viagem}/aprovar', [ViagemController::class, 'aprovar']);
        Route::post('/viagens/{viagem}/cancelar', [ViagemController::class, 'cancelar']);
        Route::post('/viagens/{viagem}/validar-financeiro', [ViagemController::class, 'validarFinanceiro']);
        Route::post('/viagens/{viagem}/emitir', [ViagemController::class, 'emitir']);

        Route::get('/financeiro/summary', [FinanceiroController::class, 'summary']);
        Route::apiResource('financeiro', FinanceiroController::class)->only(['index', 'store'])->parameters([
            'financeiro' => 'financeiro',
        ]);
        Route::post('/financeiro/{financeiro}/pagar', [FinanceiroController::class, 'pagar']);
        Route::post('/financeiro/{financeiro}/cancelar', [FinanceiroController::class, 'cancelar']);
    });
});
