<?php

namespace App\Models;

use App\Enums\PassageiroStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'legacy_id',
    'empresa_id',
    'orcamento_id',
    'nome_passageiros',
    'cpf',
    'rg',
    'data_nascimento',
    'sexo',
    'telefone',
    'email',
    'cargo',
    'assento',
    'valor',
    'status',
])]
class Passageiro extends Model
{
    use HasFactory;

    protected $table = 'passageiros';

    protected function casts(): array
    {
        return [
            'data_nascimento' => 'date',
            'valor' => 'decimal:2',
            'status' => PassageiroStatus::class,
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

    public function viagens(): BelongsToMany
    {
        return $this->belongsToMany(Viagem::class, 'passageiro_viagem')
            ->withPivot(['assento', 'ticket', 'valor'])
            ->withTimestamps();
    }
}
