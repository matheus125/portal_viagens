<?php

use App\Controllers\ViagensController;
use App\Core\Response;

$app->get('/admin/viagens', [ViagensController::class, 'index']);
$app->get('/viagens', [ViagensController::class, 'index']);
$app->get('/viagens/', [ViagensController::class, 'index']);
$app->get('/admin/viagens/create', [ViagensController::class, 'create']);
$app->post('/admin/viagens/create', [ViagensController::class, 'store']);
$app->get('/admin/viagens/:id', [ViagensController::class, 'show']);
$app->post('/admin/viagens/:id/analisar', [ViagensController::class, 'analyze']);
$app->post('/admin/viagens/:id/aprovar', [ViagensController::class, 'approve']);
$app->post('/admin/viagens/:id/financeiro', [ViagensController::class, 'finance']);
$app->post('/admin/viagens/:id/emitir', [ViagensController::class, 'emit']);
$app->post('/admin/viagens/:id/cancelar', [ViagensController::class, 'cancel']);
$app->get('/admin/viagens/:id/pdf', [ViagensController::class, 'pdf']);

$app->get('/admin/empresa', function () {
    Response::redirect('/admin/viagens');
});
