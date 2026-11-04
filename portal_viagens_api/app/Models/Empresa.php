<?php

namespace App\Models;

use App\Enums\EmpresaStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'legacy_id',
    'razao_social',
    'nome_fantasia',
    'cnpj',
    'codigo_empresa',
    'orgao',
    'contrato',
    'responsavel',
    'telefone',
    'email',
    'endereco',
    'cidade',
    'uf',
    'numero_os',
    'status_os',
    'consultor',
    'local_servico',
    'centro_custo',
    'limite_orcamento',
    'status',
])]
class Empresa extends Model
{
    use HasFactory;

    protected $table = 'empresas';

    protected function casts(): array
    {
        return [
            'limite_orcamento' => 'decimal:2',
            'status' => EmpresaStatus::class,
        ];
    }

    public function passageiros(): HasMany
    {
        return $this->hasMany(Passageiro::class);
    }

    public function orcamentos(): HasMany
    {
        return $this->hasMany(Orcamento::class);
    }

    public function viagens(): HasMany
    {
        return $this->hasMany(Viagem::class);
    }

    public function lancamentosFinanceiros(): HasMany
    {
        return $this->hasMany(LancamentoFinanceiro::class);
    }
}
