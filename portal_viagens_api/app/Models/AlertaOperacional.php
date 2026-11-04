<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['titulo', 'tipo', 'data_referencia', 'resolvido'])]
class AlertaOperacional extends Model
{
    protected $table = 'alertas_operacionais';

    protected function casts(): array
    {
        return [
            'data_referencia' => 'date',
            'resolvido' => 'boolean',
        ];
    }
}
