<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'legacy_id',
    'viagem_id',
    'localizador',
    'ticket',
    'qr_code',
    'pdf_path',
    'data_emissao',
    'emitido_por',
])]
class Emissao extends Model
{
    use HasFactory;

    protected $table = 'emissoes';

    protected function casts(): array
    {
        return [
            'data_emissao' => 'datetime',
        ];
    }

    public function viagem(): BelongsTo
    {
        return $this->belongsTo(Viagem::class);
    }

    public function emissor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'emitido_por');
    }
}
