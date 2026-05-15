<?php

use App\Core\Csrf;
use App\Core\Response;
use Hcode\Model\Colaboradores;
use Hcode\PageAdmin;

$app->get('/admin/empresas', function () {
    Colaboradores::verifyLogin();

    $page = new PageAdmin();
    $page->setTpl('empresas', [
        'empresas' => Colaboradores::lista_contato(),
    ]);
});

$app->get('/empresas', function () {
    Response::redirect('/admin/empresas');
});

$app->get('/empresas/', function () {
    Response::redirect('/admin/empresas');
});

$app->get('/admin/empresa/create', function () {
    Colaboradores::verifyLogin();

    $page = new PageAdmin();
    $page->setTpl('empresa-create', [
        'empresa' => [
            'id' => '',
            'razao_social' => '',
            'codigo_empresa' => '',
            'orgao' => '',
            'contrato' => '',
            'uf' => '',
            'numero_os' => '',
            'status_os' => '',
            'consultor' => '',
            'telefone' => '',
            'email' => '',
            'local_servico' => '',
        ],
        'csrf_field' => Csrf::field(),
    ]);
});

$app->post('/admin/empresa/create', function () {
    Colaboradores::verifyLogin();
    Csrf::validateRequest();

    $empresa = new Colaboradores();
    $empresa->setData($_POST);
    $empresa->salvar_contato_empresa();

    Response::redirect('/admin/empresas');
});

$app->get('/admin/empresas/create', function () {
    Response::redirect('/admin/empresa/create');
});

$app->get('/admin/empresas/:id/delete', function ($id) {
    Colaboradores::verifyLogin();

    $empresa = new Colaboradores();
    $empresa->delete((int) $id);

    Response::redirect('/admin/empresas');
});

$app->get('/admin/empresas/:id', function ($id) {
    Colaboradores::verifyLogin();

    $empresa = new Colaboradores();
    $empresa->get((int) $id);

    $page = new PageAdmin();
    $page->setTpl('empresa-create', [
        'empresa' => $empresa->getValues(),
        'csrf_field' => Csrf::field(),
    ]);
});

$app->post('/admin/empresas/:id', function ($id) {
    Colaboradores::verifyLogin();
    Csrf::validateRequest();

    $empresa = new Colaboradores();
    $_POST['id'] = (int) $id;
    $empresa->setData($_POST);
    $empresa->salvar_contato_empresa();

    Response::redirect('/admin/empresas');
});
