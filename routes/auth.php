<?php

use App\Controllers\AuthController;

$app->get('/admin/login', [AuthController::class, 'loginForm']);
$app->get('/admin/login/', [AuthController::class, 'loginForm']);
$app->post('/admin/login', [AuthController::class, 'login']);
$app->post('/admin/login/', [AuthController::class, 'login']);
$app->get('/admin/logout', [AuthController::class, 'logout']);
$app->get('/admin/logout/', [AuthController::class, 'logout']);
$app->get('/admin/forgot', [AuthController::class, 'forgotForm']);
$app->get('/admin/forgot/', [AuthController::class, 'forgotForm']);
$app->post('/admin/forgot', [AuthController::class, 'forgot']);
$app->post('/admin/forgot/', [AuthController::class, 'forgot']);
$app->get('/login', [AuthController::class, 'loginForm']);
$app->get('/login/', [AuthController::class, 'loginForm']);
$app->post('/login', [AuthController::class, 'login']);
$app->post('/login/', [AuthController::class, 'login']);
$app->get('/logout', [AuthController::class, 'logout']);
$app->get('/logout/', [AuthController::class, 'logout']);
$app->get('/forgot', [AuthController::class, 'forgotForm']);
$app->get('/forgot/', [AuthController::class, 'forgotForm']);
$app->post('/forgot', [AuthController::class, 'forgot']);
$app->post('/forgot/', [AuthController::class, 'forgot']);
