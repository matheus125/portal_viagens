<?php

session_start();

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    \App\Controllers\AuthController::login();
    exit;
}

\App\Controllers\AuthController::loginForm();
