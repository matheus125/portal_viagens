<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Response;
use App\Middlewares\AuthGuard;
use App\Models\Financeiro;
use App\Services\AuditService;
use Hcode\PageAdmin;

class FinanceiroController
{
    public static function index(): void
    {
        AuthGuard::requireRole(['Administrador', 'Financeiro', 'Supervisor']);

        $page = new PageAdmin();
        $page->setTpl('financeiro', [
            'summary' => Financeiro::summary(),
            'lancamentos' => Financeiro::listAll(),
            'empresas' => Financeiro::empresas(),
            'viagens' => Financeiro::viagens(),
            'csrf_field' => Csrf::field(),
        ]);
    }

    public static function store(): void
    {
        AuthGuard::requireRole(['Administrador', 'Financeiro', 'Supervisor']);
        Csrf::validateRequest();

        Financeiro::create($_POST);
        AuditService::log('financeiro', 'lancamento_criado', $_POST);
        Response::redirect('/admin/financeiro');
    }

    public static function pay($id): void
    {
        AuthGuard::requireRole(['Administrador', 'Financeiro', 'Supervisor']);
        Csrf::validateRequest();

        Financeiro::markPaid((int) $id);
        AuditService::log('financeiro', 'lancamento_pago', ['id' => (int) $id]);
        Response::redirect('/admin/financeiro');
    }

    public static function cancel($id): void
    {
        AuthGuard::requireRole(['Administrador', 'Financeiro', 'Supervisor']);
        Csrf::validateRequest();

        Financeiro::cancel((int) $id);
        AuditService::log('financeiro', 'lancamento_cancelado', ['id' => (int) $id]);
        Response::redirect('/admin/financeiro');
    }
}

