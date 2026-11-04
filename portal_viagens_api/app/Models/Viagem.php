<?php

namespace App\Models;

use App\Enums\ViagemStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'legacy_id',
    'empresa_id',
    'orcamento_id',
    'consultor_id',
    'origem',
    'destino',
    'data_ida',
    'data_volta',
    'companhia',
    'classe',
    'escalas',
    'bagagem',
    'localizador',
    'status',
    'valor_total',
    'observacoes',
])]
class Viagem extends Model
{
    use HasFactory;

    protected $table = 'viagens';

    protected function casts(): array
    {
        return [
            'data_ida' => 'datetime',
            'data_volta' => 'datetime',
            'status' => ViagemStatus::class,
            'valor_total' => 'decimal:2',
        ];
    }

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }

    public function orcamento(): BelongsTo
    {
        return $this->belongsTo(Orcamento::class);
    }

    public function consultor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'consultor_id');
    }

    public function passageiros(): BelongsToMany
    {
        return $this->belongsToMany(Passageiro::class, 'passageiro_viagem')
            ->withPivot(['assento', 'ticket', 'valor'])
            ->withTimestamps();
    }

    public function emissoes(): HasMany
    {
        return $this->hasMany(Emissao::class);
    }

    public function lancamentosFinanceiros(): HasMany
    {
        return $this->hasMany(LancamentoFinanceiro::class);
    }
}
