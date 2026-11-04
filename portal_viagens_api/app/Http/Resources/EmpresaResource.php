<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmpresaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'legacy_id' => $this->legacy_id,
            'razao_social' => $this->razao_social,
            'nome_fantasia' => $this->nome_fantasia,
            'cnpj' => $this->cnpj,
            'codigo_empresa' => $this->codigo_empresa,
            'orgao' => $this->orgao,
            'contrato' => $this->contrato,
            'responsavel' => $this->responsavel,
            'telefone' => $this->telefone,
            'email' => $this->email,
            'cidade' => $this->cidade,
            'uf' => $this->uf,
            'numero_os' => $this->numero_os,
            'status_os' => $this->status_os,
            'consultor' => $this->consultor,
            'local_servico' => $this->local_servico,
            'centro_custo' => $this->centro_custo,
            'limite_orcamento' => $this->limite_orcamento,
            'status' => $this->status?->value ?? $this->status,
            'created_at' => $this->created_at,
        ];
    }
}
