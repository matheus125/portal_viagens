<?php

use App\Controllers\DashboardController;

$app->get('/', [DashboardController::class, 'index']);
$app->get('/dashboard', [DashboardController::class, 'index']);
$app->get('/dashboard/', [DashboardController::class, 'index']);
$app->get('/admin', [DashboardController::class, 'index']);
$app->get('/admin/', [DashboardController::class, 'index']);
$app->get('/admin/index', [DashboardController::class, 'index']);
$app->get('/admin/index/', [DashboardController::class, 'index']);
