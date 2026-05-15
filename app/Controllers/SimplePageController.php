<?php

namespace App\Controllers;

use Hcode\Model\User;
use Hcode\PageAdmin;

class SimplePageController
{
    public static function render(string $template): void
    {
        User::verifyLogin();

        $page = new PageAdmin();
        $page->setTpl($template);
    }
}

