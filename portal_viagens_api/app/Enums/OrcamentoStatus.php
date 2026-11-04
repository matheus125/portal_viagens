<?php

namespace App\Enums;

enum OrcamentoStatus: string
{
    case Pendente = 'Pendente';
    case Aprovado = 'Aprovado';
    case Reprovado = 'Reprovado';
    case Convertido = 'Convertido';
    case Vencido = 'Vencido';
}
