<?php

session_start();

require_once 'vendor/autoload.php';
require_once 'app/bootstrap.php';

use Slim\Slim;

$app = new Slim();
$app->config('debug', true);

require_once 'functions.php';
require_once 'routes/auth.php';
require_once 'routes/dashboard.php';
require_once 'routes/usuarios.php';
require_once 'routes/empresas.php';
require_once 'routes/passageiros.php';
require_once 'routes/viagens.php';
require_once 'routes/orcamentos.php';
require_once 'routes/financeiro.php';
require_once 'routes/relatorios.php';
require_once 'routes/configuracoes.php';
require_once 'routes/api.php';

$app->run();
