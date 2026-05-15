<?php

use App\Controllers\ApiController;

$app->get('/api/v1/dashboard', [ApiController::class, 'dashboard']);
$app->get('/api/v1/viagens', [ApiController::class, 'viagens']);
$app->get('/api/v1/financeiro', [ApiController::class, 'financeiro']);

