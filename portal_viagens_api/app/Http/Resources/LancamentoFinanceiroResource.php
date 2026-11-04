<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LancamentoFinanceiroResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'legacy_id' => $this->legacy_id,
            'empresa_id' => $this->empresa_id,
            'viagem_id' => $this->viagem_id,
            'tipo' => $this->tipo?->value ?? $this->tipo,
            'centro_custo' => $this->centro_custo,
            'descricao' => $this->descricao,
            'valor_total' => $this->valor_total,
            'data_vencimento' => $this->data_vencimento,
            'data_pagamento' => $this->data_pagamento,
            'status' => $this->status?->value ?? $this->status,
            'empresa' => new EmpresaResource($this->whenLoaded('empresa')),
            'created_at' => $this->created_at,
        ];
    }
}
