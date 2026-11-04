<?php

namespace App\Http\Requests;

use App\Enums\OrcamentoStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrcamentoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'empresa_id' => ['nullable', 'exists:empresas,id'],
            'localizador' => ['nullable', 'string', 'max:60'],
            'status' => ['nullable', Rule::enum(OrcamentoStatus::class)],
            'data_emissao' => ['nullable', 'date'],
            'origem' => ['required', 'string', 'max:120'],
            'destino' => ['required', 'string', 'max:120'],
            'duracao' => ['nullable', 'string', 'max:60'],
            'escalas' => ['nullable', 'string', 'max:120'],
            'bagagem' => ['nullable', 'string', 'max:120'],
            'familia' => ['nullable', 'string', 'max:120'],
            'classe' => ['nullable', 'string', 'max:80'],
            'companhia' => ['nullable', 'string', 'max:120'],
            'validade' => ['nullable', 'date'],
            'tarifa' => ['required', 'numeric', 'min:0'],
            'taxa' => ['required', 'numeric', 'min:0'],
            'tx_embarque' => ['required', 'numeric', 'min:0'],
        ];
    }
}
