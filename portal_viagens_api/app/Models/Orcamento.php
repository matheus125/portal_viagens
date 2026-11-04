<?php

namespace App\Models;

use App\Enums\OrcamentoStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'legacy_id',
    'empresa_id',
    'localizador',
    'status',
    'data_emissao',
    'origem',
    'destino',
    'duracao',
    'escalas',
    'bagagem',
    'familia',
    'classe',
    'companhia',
    'validade',
    'tarifa',
    'taxa',
    'tx_embarque',
    'total',
])]
class Orcamento extends Model
{
    use HasFactory;

    protected $table = 'orcamentos';

    protected function casts(): array
    {
        return [
            'status' => OrcamentoStatus::class,
            'data_emissao' => 'datetime',
            'validade' => 'datetime',
            'tarifa' => 'decimal:2',
            'taxa' => 'decimal:2',
            'tx_embarque' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Orcamento $orcamento): void {
            $orcamento->total = (float) $orcamento->tarifa + (float) $orcamento->taxa + (float) $orcamento->tx_embarque;
        });
    }

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }

    public function passageiros(): HasMany
    {
        return $this->hasMany(Passageiro::class);
    }

    public function viagens(): HasMany
    {
        return $this->hasMany(Viagem::class);
    }
}
