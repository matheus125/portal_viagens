<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['chave', 'valor', 'tipo'])]
class Configuracao extends Model
{
    protected $table = 'configuracoes';
}
