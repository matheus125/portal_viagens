<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ViagemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'legacy_id' => $this->legacy_id,
            'empresa_id' => $this->empresa_id,
            'orcamento_id' => $this->orcamento_id,
            'consultor_id' => $this->consultor_id,
            'origem' => $this->origem,
            'destino' => $this->destino,
            'data_ida' => $this->data_ida,
            'data_volta' => $this->data_volta,
            'companhia' => $this->companhia,
            'classe' => $this->classe,
            'escalas' => $this->escalas,
            'bagagem' => $this->bagagem,
            'localizador' => $this->localizador,
            'status' => $this->status?->value ?? $this->status,
            'valor_total' => $this->valor_total,
            'observacoes' => $this->observacoes,
            'empresa' => new EmpresaResource($this->whenLoaded('empresa')),
            'orcamento' => new OrcamentoResource($this->whenLoaded('orcamento')),
            'passageiros' => PassageiroResource::collection($this->whenLoaded('passageiros')),
            'financeiro' => LancamentoFinanceiroResource::collection($this->whenLoaded('lancamentosFinanceiros')),
            'emissoes' => EmissaoResource::collection($this->whenLoaded('emissoes')),
            'created_at' => $this->created_at,
        ];
    }
}
