<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrcamentoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'legacy_id' => $this->legacy_id,
            'empresa_id' => $this->empresa_id,
            'localizador' => $this->localizador,
            'status' => $this->status?->value ?? $this->status,
            'data_emissao' => $this->data_emissao,
            'origem' => $this->origem,
            'destino' => $this->destino,
            'duracao' => $this->duracao,
            'escalas' => $this->escalas,
            'bagagem' => $this->bagagem,
            'familia' => $this->familia,
            'classe' => $this->classe,
            'companhia' => $this->companhia,
            'validade' => $this->validade,
            'tarifa' => $this->tarifa,
            'taxa' => $this->taxa,
            'tx_embarque' => $this->tx_embarque,
            'total' => $this->total,
            'empresa' => new EmpresaResource($this->whenLoaded('empresa')),
            'created_at' => $this->created_at,
        ];
    }
}
