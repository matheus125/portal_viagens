<?php

namespace App\Models;

use App\Enums\FinanceiroStatus;
use App\Enums\FinanceiroTipo;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'legacy_id',
    'empresa_id',
    'viagem_id',
    'tipo',
    'centro_custo',
    'descricao',
    'valor_total',
    'data_vencimento',
    'data_pagamento',
    'status',
])]
class LancamentoFinanceiro extends Model
{
    use HasFactory;

    protected $table = 'lancamentos_financeiros';

    protected function casts(): array
    {
        return [
            'tipo' => FinanceiroTipo::class,
            'status' => FinanceiroStatus::class,
            'valor_total' => 'decimal:2',
            'data_vencimento' => 'date',
            'data_pagamento' => 'date',
        ];
    }

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }

    public function viagem(): BelongsTo
    {
        return $this->belongsTo(Viagem::class);
    }
}
