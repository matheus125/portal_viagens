<?php

use App\Controllers\RelatoriosController;

$app->get('/admin/relatorios', [RelatoriosController::class, 'index']);
$app->get('/relatorios', [RelatoriosController::class, 'index']);
$app->get('/relatorios/', [RelatoriosController::class, 'index']);
$app->get('/admin/relatorios/:tipo/:formato', [RelatoriosController::class, 'export']);
