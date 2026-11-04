<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PassageiroResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'legacy_id' => $this->legacy_id,
            'empresa_id' => $this->empresa_id,
            'orcamento_id' => $this->orcamento_id,
            'nome_passageiros' => $this->nome_passageiros,
            'cpf' => $this->cpf,
            'rg' => $this->rg,
            'data_nascimento' => $this->data_nascimento,
            'sexo' => $this->sexo,
            'telefone' => $this->telefone,
            'email' => $this->email,
            'cargo' => $this->cargo,
            'assento' => $this->assento,
            'valor' => $this->valor,
            'status' => $this->status?->value ?? $this->status,
            'empresa' => new EmpresaResource($this->whenLoaded('empresa')),
            'created_at' => $this->created_at,
        ];
    }
}
