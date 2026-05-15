<?php

namespace App\Controllers;

use App\Core\Response;
use App\Models\Financeiro;
use App\Models\Viagem;
use App\Services\DashboardService;
use Hcode\DB\Sql;

class ApiController
{
    public static function dashboard(): void
    {
        self::guard();
        Response::json(['success' => true, 'data' => DashboardService::summary()]);
    }

    public static function viagens(): void
    {
        self::guard();
        Response::json(['success' => true, 'data' => Viagem::listAll()]);
    }

    public static function financeiro(): void
    {
        self::guard();
        Response::json([
            'success' => true,
            'summary' => Financeiro::summary(),
            'data' => Financeiro::listAll(),
        ]);
    }

    private static function guard(): void
    {
        $token = self::configuredToken();
        if (!$token) {
            return;
        }

        $provided = $_SERVER['HTTP_X_API_TOKEN'] ?? ($_GET['token'] ?? '');
        if (!hash_equals($token, (string) $provided)) {
            Response::json(['success' => false, 'message' => 'Token invalido.'], 401);
            exit;
        }
    }

    private static function configuredToken(): ?string
    {
        try {
            $rows = (new Sql())->select("SELECT valor FROM configuracoes WHERE chave = 'api.token' LIMIT 1");
            $value = trim($rows[0]['valor'] ?? '');
            return $value !== '' ? $value : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}

