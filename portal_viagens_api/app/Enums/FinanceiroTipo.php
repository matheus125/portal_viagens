<?php

namespace App\Enums;

enum FinanceiroTipo: string
{
    case Pagar = 'Pagar';
    case Receber = 'Receber';
    case Reembolso = 'Reembolso';
    case Comissao = 'Comissao';
}
