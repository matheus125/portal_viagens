<?php

namespace App\Services;

use Hcode\DB\Sql;
use Hcode\Model\User;

class AuditService
{
    public static function log(string $modulo, string $acao, array $payload = []): void
    {
        try {
            $user = User::getFromSession();
            $iduser = $user->getiduser() ?: null;

            (new Sql())->query("
                INSERT INTO logs (iduser, modulo, acao, payload, ip, user_agent)
                VALUES (:iduser, :modulo, :acao, :payload, :ip, :user_agent)
            ", [
                ':iduser' => $iduser,
                ':modulo' => $modulo,
                ':acao' => $acao,
                ':payload' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                ':ip' => $_SERVER['REMOTE_ADDR'] ?? null,
                ':user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            ]);
        } catch (\Throwable $e) {
            // Auditoria nunca deve derrubar o fluxo principal.
        }
    }
}

