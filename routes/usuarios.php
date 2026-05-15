<?php

use App\Core\Csrf;
use App\Core\Response;
use Hcode\DB\Sql;
use Hcode\Model\User;
use Hcode\PageAdmin;

$app->get('/admin/usuarios', function () {
    User::verifyLogin();

    $page = new PageAdmin();
    $page->setTpl('users', ['users' => User::listAll()]);
});

$app->get('/usuarios', function () {
    Response::redirect('/admin/usuarios');
});

$app->get('/usuarios/', function () {
    Response::redirect('/admin/usuarios');
});

$app->get('/admin/users', function () {
    Response::redirect('/admin/usuarios');
});

$app->get('/admin/usuarios/create', function () {
    User::verifyLogin();

    $page = new PageAdmin();
    $page->setTpl('users-create', ['csrf_field' => Csrf::field()]);
});

$app->post('/admin/usuarios/create', function () {
    User::verifyLogin();
    Csrf::validateRequest();

    $user = new User();
    $_POST['inadmin'] = isset($_POST['inadmin']) ? 1 : 0;
    $user->setData($_POST);
    $user->save();

    (new Sql())->query("UPDATE tb_users SET tipo_usuario = :tipo_usuario, status = :status WHERE iduser = :iduser", [
        ':tipo_usuario' => $_POST['tipo_usuario'] ?? 'Operador',
        ':status' => $_POST['status'] ?? 'Ativo',
        ':iduser' => $user->getiduser(),
    ]);

    Response::redirect('/admin/usuarios');
});

$app->get('/admin/usuarios/:iduser/password', function ($iduser) {
    User::verifyLogin();

    $user = new User();
    $user->get((int) $iduser);

    $page = new PageAdmin();
    $page->setTpl('users-password', [
        'user' => $user->getValues(),
        'msgError' => User::getError(),
        'msgSuccess' => User::getSuccess(),
        'csrf_field' => Csrf::field(),
    ]);
});

$app->post('/admin/usuarios/:iduser/password', function ($iduser) {
    User::verifyLogin();
    Csrf::validateRequest();

    if (empty($_POST['despassword']) || empty($_POST['despassword-confirm'])) {
        User::setError('Preencha a nova senha e a confirmacao.');
        Response::redirect('/admin/usuarios/' . (int) $iduser . '/password');
    }

    if ($_POST['despassword'] !== $_POST['despassword-confirm']) {
        User::setError('Confirme corretamente as senhas.');
        Response::redirect('/admin/usuarios/' . (int) $iduser . '/password');
    }

    $user = new User();
    $user->get((int) $iduser);
    $user->setPassword(User::getPasswordHash($_POST['despassword']));
    User::setSuccess('Senha alterada com sucesso.');

    Response::redirect('/admin/usuarios/' . (int) $iduser . '/password');
});

$app->get('/admin/usuarios/:iduser/delete', function ($iduser) {
    User::verifyLogin();

    $user = new User();
    $user->get((int) $iduser);
    $user->delete();

    Response::redirect('/admin/usuarios');
});

$app->get('/admin/users/:iduser/delete', function ($iduser) {
    Response::redirect('/admin/usuarios/' . (int) $iduser . '/delete');
});

$app->get('/admin/users/:iduser/password', function ($iduser) {
    Response::redirect('/admin/usuarios/' . (int) $iduser . '/password');
});

$app->get('/admin/usuarios/:iduser', function ($iduser) {
    User::verifyLogin();

    $user = new User();
    $user->get((int) $iduser);

    $page = new PageAdmin();
    $page->setTpl('users-update', [
        'user' => $user->getValues(),
        'csrf_field' => Csrf::field(),
    ]);
});

$app->post('/admin/usuarios/:iduser', function ($iduser) {
    User::verifyLogin();
    Csrf::validateRequest();

    $user = new User();
    $user->get((int) $iduser);
    $_POST['iduser'] = (int) $iduser;
    $_POST['inadmin'] = isset($_POST['inadmin']) ? 1 : 0;
    $user->setData($_POST);
    $user->update();

    (new Sql())->query("UPDATE tb_users SET tipo_usuario = :tipo_usuario, status = :status WHERE iduser = :iduser", [
        ':tipo_usuario' => $_POST['tipo_usuario'] ?? 'Operador',
        ':status' => $_POST['status'] ?? 'Ativo',
        ':iduser' => (int) $iduser,
    ]);

    Response::redirect('/admin/usuarios');
});

$app->get('/admin/users/:iduser', function ($iduser) {
    Response::redirect('/admin/usuarios/' . (int) $iduser);
});
