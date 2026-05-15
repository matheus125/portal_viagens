<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Response;
use App\Services\AuditService;
use Hcode\DB\Sql;
use Hcode\Model\User;
use Hcode\PageAdmin;

class AuthController
{
    public static function loginForm(): void
    {
        $page = new PageAdmin([
            'header' => false,
            'footer' => false,
            'data' => ['csrf_field' => Csrf::field()],
        ]);

        $page->setTpl('login', [
            'error' => User::getError(),
            'csrf_field' => Csrf::field(),
        ]);
    }

    public static function login(): void
    {
        Csrf::validateRequest();
        $login = $_POST['login'] ?? $_POST['cpf'] ?? '';
        $password = $_POST['password'] ?? $_POST['senha'] ?? '';

        try {
            $candidate = self::findUser($login);

            if ($candidate && !empty($candidate['locked_until']) && strtotime($candidate['locked_until']) > time()) {
                AuditService::log('auth', 'login_bloqueado', ['login' => $login]);
                throw new \Exception('Usuario bloqueado temporariamente. Tente novamente mais tarde.');
            }

            $user = User::login($login, $password);

            (new Sql())->query("UPDATE tb_users SET failed_attempts = 0, locked_until = NULL, last_login = NOW() WHERE iduser = :iduser", [
                ':iduser' => $user->getiduser(),
            ]);

            $_SESSION['last_activity'] = time();
            AuditService::log('auth', 'login_sucesso', ['login' => $login]);
            Response::redirect('/admin/index/');
        } catch (\Exception $e) {
            self::registerFailedAttempt($login);
            AuditService::log('auth', 'login_falhou', ['login' => $login, 'message' => $e->getMessage()]);
            User::setError($e->getMessage());
            Response::redirect('/admin/login/');
        }
    }

    public static function logout(): void
    {
        AuditService::log('auth', 'logout');
        User::logout();
        Response::redirect('/admin/login');
    }

    public static function forgotForm(): void
    {
        $page = new PageAdmin([
            'header' => false,
            'footer' => false,
            'data' => ['csrf_field' => Csrf::field()],
        ]);

        $page->setTpl('forgot', [
            'error' => User::getError(),
            'success' => User::getSuccess(),
            'csrf_field' => Csrf::field(),
        ]);
    }

    public static function forgot(): void
    {
        Csrf::validateRequest();

        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            User::setError('Informe um e-mail valido.');
            Response::redirect('/admin/forgot');
        }

        $sql = new Sql();
        $users = $sql->select("
            SELECT u.iduser, p.email
            FROM tb_users u
            JOIN tb_persons p ON p.idperson = u.idperson
            WHERE p.email = :email
            LIMIT 1
        ", [':email' => $email]);

        if (!$users) {
            AuditService::log('auth', 'recuperacao_senha_email_nao_encontrado', ['email' => $email]);
            User::setError('E-mail nao encontrado.');
            Response::redirect('/admin/forgot');
        }

        $temporaryPassword = 'Viagem' . random_int(100000, 999999);
        $sql->query("UPDATE tb_users SET password = :password, failed_attempts = 0, locked_until = NULL, status = 'Ativo' WHERE iduser = :iduser", [
            ':password' => User::getPasswordHash($temporaryPassword),
            ':iduser' => $users[0]['iduser'],
        ]);

        AuditService::log('auth', 'recuperacao_senha', ['email' => $email]);
        User::setSuccess('Senha temporaria gerada: ' . $temporaryPassword);
        Response::redirect('/admin/forgot');
    }

    private static function findUser(string $login): ?array
    {
        $result = (new Sql())->select("
            SELECT u.*, p.email, p.cpf
            FROM tb_users u
            JOIN tb_persons p ON p.idperson = u.idperson
            WHERE u.login = :login OR p.email = :login OR p.cpf = :login
            LIMIT 1
        ", [':login' => $login]);

        return $result[0] ?? null;
    }

    private static function registerFailedAttempt(string $login): void
    {
        $user = self::findUser($login);
        if (!$user) {
            return;
        }

        $attempts = ((int) ($user['failed_attempts'] ?? 0)) + 1;
        $lockedUntil = $attempts >= 5 ? date('Y-m-d H:i:s', strtotime('+15 minutes')) : null;

        (new Sql())->query("
            UPDATE tb_users
            SET failed_attempts = :attempts, locked_until = :locked_until
            WHERE iduser = :iduser
        ", [
            ':attempts' => $attempts,
            ':locked_until' => $lockedUntil,
            ':iduser' => $user['iduser'],
        ]);
    }
}
