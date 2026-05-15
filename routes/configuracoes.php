<?php

use App\Controllers\ConfiguracoesController;

$app->get('/admin/configuracoes', [ConfiguracoesController::class, 'index']);
$app->get('/configuracoes', [ConfiguracoesController::class, 'index']);
$app->get('/configuracoes/', [ConfiguracoesController::class, 'index']);
$app->post('/admin/configuracoes', [ConfiguracoesController::class, 'save']);
