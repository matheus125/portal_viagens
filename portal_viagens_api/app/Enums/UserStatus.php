<?php

namespace App\Enums;

enum UserStatus: string
{
    case Ativo = 'Ativo';
    case Inativo = 'Inativo';
    case Bloqueado = 'Bloqueado';
}
