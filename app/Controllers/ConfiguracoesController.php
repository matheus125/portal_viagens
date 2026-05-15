<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Response;
use App\Middlewares\AuthGuard;
use App\Models\Configuracao;
use App\Services\AuditService;
use Hcode\PageAdmin;

class ConfiguracoesController
{
    public static function index(): void
    {
        AuthGuard::requireRole(['Administrador']);

        $page = new PageAdmin();
        $page->setTpl('configuracoes', [
            'config' => Configuracao::asMap(),
            'csrf_field' => Csrf::field(),
        ]);
    }

    public static function save(): void
    {
        AuthGuard::requireRole(['Administrador']);
        Csrf::validateRequest();

        Configuracao::saveMany($_POST);
        AuditService::log('configuracoes', 'configuracoes_salvas', array_keys($_POST));
        Response::redirect('/admin/configuracoes');
    }
}

