<?php

use App\Controllers\FinanceiroController;

$app->get('/admin/financeiro', [FinanceiroController::class, 'index']);
$app->get('/financeiro', [FinanceiroController::class, 'index']);
$app->get('/financeiro/', [FinanceiroController::class, 'index']);
$app->post('/admin/financeiro/create', [FinanceiroController::class, 'store']);
$app->post('/admin/financeiro/:id/pagar', [FinanceiroController::class, 'pay']);
$app->post('/admin/financeiro/:id/cancelar', [FinanceiroController::class, 'cancel']);
