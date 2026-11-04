<?php

namespace App\Enums;

enum ViagemStatus: string
{
    case Solicitacao = 'Solicitacao';
    case EmAnalise = 'Em analise';
    case Aprovada = 'Aprovada';
    case Emitida = 'Emitida';
    case Cancelada = 'Cancelada';
    case Finalizada = 'Finalizada';
}
