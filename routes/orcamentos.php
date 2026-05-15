<?php

use App\Core\Csrf;
use App\Core\Response;
use Hcode\DB\Sql;
use Hcode\Model\Orcamentos;
use Hcode\PageAdmin;

$app->get('/admin/orcamentos', function () {
    Orcamentos::verifyLogin();

    $page = new PageAdmin();
    $page->setTpl('orcamentos', ['orcamentos' => Orcamentos::lista_orcamentos()]);
});

$app->get('/orcamentos', function () {
    Response::redirect('/admin/orcamentos');
});

$app->get('/orcamentos/', function () {
    Response::redirect('/admin/orcamentos');
});

$app->get('/admin/cotacoes', function () {
    Response::redirect('/admin/orcamentos');
});

$app->get('/admin/orcamentos/create', function () {
    Orcamentos::verifyLogin();

    $page = new PageAdmin();
    $page->setTpl('orcamentos-create', [
        'empresas' => (new Sql())->select("SELECT id, razao_social FROM empresas WHERE status = 'Ativa' ORDER BY razao_social"),
        'csrf_field' => Csrf::field(),
    ]);
});

$app->post('/admin/orcamentos/salvar', function () {
    Orcamentos::verifyLogin();

    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    $isJson = stripos($contentType, 'application/json') !== false;

    if ($isJson) {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            Response::json(['success' => false, 'message' => 'JSON invalido.'], 422);
            return;
        }
    } else {
        Csrf::validateRequest();
        $data = $_POST;
    }

    $orcamento = new Orcamentos();
    $orcamento->setData($data);
    $result = $orcamento->salvar();

    if ($isJson) {
        Response::json($result, !empty($result['success']) ? 200 : 422);
        return;
    }

    if (empty($result['success'])) {
        Orcamentos::setError($result['message'] ?? 'Erro ao salvar orcamento.');
        Response::redirect('/admin/orcamentos/create');
    }

    Response::redirect('/admin/orcamentos');
});

$app->get('/admin/orcamentos/:id/delete', function ($id) {
    Orcamentos::verifyLogin();

    $orcamento = new Orcamentos();
    $orcamento->delete((int) $id);

    Response::redirect('/admin/orcamentos');
});

$app->get('/admin/orcamentos/:id', function ($id) {
    Orcamentos::verifyLogin();

    $orcamento = new Orcamentos();
    $orcamento->get((int) $id);

    $page = new PageAdmin();
    $page->setTpl('orcamentos-update', [
        'orcamentos' => $orcamento->getValues(),
        'empresas' => (new Sql())->select("SELECT id, razao_social FROM empresas WHERE status = 'Ativa' ORDER BY razao_social"),
        'csrf_field' => Csrf::field(),
    ]);
});

$app->post('/admin/orcamentos/:id', function ($id) {
    Orcamentos::verifyLogin();
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    $isJson = stripos($contentType, 'application/json') !== false;

    $orcamento = new Orcamentos();
    $data = $isJson ? json_decode(file_get_contents('php://input'), true) : $_POST;
    if (!$isJson) {
        Csrf::validateRequest();
    }

    $data = is_array($data) ? $data : [];
    $data['id'] = (int) $id;
    $orcamento->setData($data);
    $result = $orcamento->salvar();

    if ($isJson) {
        Response::json($result, !empty($result['success']) ? 200 : 422);
        return;
    }

    Response::redirect('/admin/orcamentos');
});
