<?php

namespace App\Enums;

enum UserRole: string
{
    case Administrador = 'Administrador';
    case Financeiro = 'Financeiro';
    case Consultor = 'Consultor';
    case Operador = 'Operador';
    case Supervisor = 'Supervisor';
}
