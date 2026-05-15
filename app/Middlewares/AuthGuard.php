<?php

namespace App\Middlewares;

use App\Services\AuditService;
use Hcode\Model\User;

class AuthGuard
{
    public const TIMEOUT_SECONDS = 1800;

    public static function ensureSession(): void
    {
        if (!User::checkLogin()) {
            header('Location: ' . (\function_exists('appUrl') ? \appUrl('/admin/login/') : '/admin/login/'));
            exit;
        }

        $lastActivity = $_SESSION['last_activity'] ?? time();
        if ((time() - (int) $lastActivity) > self::TIMEOUT_SECONDS) {
            AuditService::log('auth', 'sessao_expirada');
            User::logout();
            header('Location: ' . (\function_exists('appUrl') ? \appUrl('/admin/login/') : '/admin/login/'));
            exit;
        }

        $_SESSION['last_activity'] = time();
    }

    public static function requireRole(array $roles): void
    {
        self::ensureSession();

        $user = User::getFromSession();
        $role = $user->gettipo_usuario() ?: ((int) $user->getinadmin() === 1 ? 'Administrador' : 'Operador');

        if (!in_array($role, $roles, true) && $role !== 'Administrador') {
            http_response_code(403);
            exit('Acesso negado.');
        }
    }
}
