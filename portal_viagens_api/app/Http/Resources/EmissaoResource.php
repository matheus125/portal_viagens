<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmissaoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'legacy_id' => $this->legacy_id,
            'viagem_id' => $this->viagem_id,
            'localizador' => $this->localizador,
            'ticket' => $this->ticket,
            'qr_code' => $this->qr_code,
            'pdf_path' => $this->pdf_path,
            'data_emissao' => $this->data_emissao,
            'emitido_por' => $this->emitido_por,
        ];
    }
}
