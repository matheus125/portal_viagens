<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Services\DashboardService;
use Hcode\Model\User;
use Hcode\PageAdmin;

class DashboardController
{
    public static function index(): void
    {
        if (!User::checkLogin()) {
            $page = new PageAdmin([
                'header' => false,
                'footer' => false,
            ]);

            $page->setTpl('login', [
                'error' => User::getError(),
                'csrf_field' => Csrf::field(),
            ]);
            return;
        }

        $page = new PageAdmin();
        $page->setTpl('index', DashboardService::summary());
    }
}
