<?php

session_start();

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../functions.php';

\App\Controllers\DashboardController::index();
