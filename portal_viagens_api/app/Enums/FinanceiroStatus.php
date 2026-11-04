<?php

namespace App\Enums;

enum FinanceiroStatus: string
{
    case Aberto = 'Aberto';
    case Pago = 'Pago';
    case Vencido = 'Vencido';
    case Cancelado = 'Cancelado';
}
