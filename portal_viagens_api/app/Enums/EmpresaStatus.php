<?php

namespace App\Enums;

enum EmpresaStatus: string
{
    case Ativa = 'Ativa';
    case Inativa = 'Inativa';
    case Suspensa = 'Suspensa';
}
