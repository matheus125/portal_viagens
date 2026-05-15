<?php

use App\Core\Csrf;
use App\Core\Response;
use Hcode\DB\Sql;
use Hcode\Model\Passageiros;
use Hcode\PageAdmin;

$app->get('/admin/passageiros', function () {
    Passageiros::verifyLogin();

    $page = new PageAdmin();
    $page->setTpl('passageiros', ['passageiros' => Passageiros::lista_passageiros()]);
});

$app->get('/admin/viajantes', function () {
    Response::redirect('/admin/passageiros');
});

$app->get('/admin/passageiros/create', function () {
    Passageiros::verifyLogin();

    $page = new PageAdmin();
    $page->setTpl('passageiros-create', [
        'empresas' => (new Sql())->select("SELECT id, razao_social FROM empresas WHERE status = 'Ativa' ORDER BY razao_social"),
        'csrf_field' => Csrf::field(),
    ]);
});

$app->post('/admin/passageiros/create', function () {
    Passageiros::verifyLogin();

    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    $isJson = stripos($contentType, 'application/json') !== false;

    if (!$isJson) {
        Csrf::validateRequest();
    }

    $data = $isJson ? json_decode(file_get_contents('php://input'), true) : $_POST;
    $passageiro = new Passageiros();
    $passageiro->setData(is_array($data) ? $data : []);

    try {
        $passageiro->salvar_orcamentos();

        if ($isJson) {
            Response::json(['status' => 'success', 'message' => 'Passageiro salvo com sucesso.']);
            return;
        }

        Response::redirect('/admin/passageiros');
    } catch (Exception $e) {
        if ($isJson) {
            Response::json(['status' => 'error', 'message' => $e->getMessage()], 422);
            return;
        }

        Passageiros::setError($e->getMessage());
        Response::redirect('/admin/passageiros/create');
    }
});

$app->get('/admin/passageiros/:id_passageiros/delete', function ($id_passageiros) {
    Passageiros::verifyLogin();

    $passageiro = new Passageiros();
    $passageiro->delete((int) $id_passageiros);

    Response::redirect('/admin/passageiros');
});

$app->get('/admin/passageiros/:id_passageiros', function ($id_passageiros) {
    Passageiros::verifyLogin();

    $passageiro = new Passageiros();
    $passageiro->get((int) $id_passageiros);

    $page = new PageAdmin();
    $page->setTpl('passageiros-update', [
        'passageiros' => $passageiro->getValues(),
        'empresas' => (new Sql())->select("SELECT id, razao_social FROM empresas WHERE status = 'Ativa' ORDER BY razao_social"),
        'csrf_field' => Csrf::field(),
    ]);
});

$app->post('/admin/passageiros/:id_passageiros', function ($id_passageiros) {
    Passageiros::verifyLogin();
    Csrf::validateRequest();

    $passageiro = new Passageiros();
    $_POST['id_passageiros'] = (int) $id_passageiros;
    $passageiro->setData($_POST);
    $passageiro->salvar_orcamentos();

    Response::redirect('/admin/passageiros');
});
