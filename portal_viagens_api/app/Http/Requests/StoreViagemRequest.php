<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreViagemRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'empresa_id' => ['nullable', 'exists:empresas,id'],
            'orcamento_id' => ['nullable', 'exists:orcamentos,id'],
            'origem' => ['required', 'string', 'max:120'],
            'destino' => ['required', 'string', 'max:120'],
            'data_ida' => ['nullable', 'date'],
            'data_volta' => ['nullable', 'date', 'after_or_equal:data_ida'],
            'companhia' => ['nullable', 'string', 'max:120'],
            'classe' => ['nullable', 'string', 'max:80'],
            'escalas' => ['nullable', 'string', 'max:120'],
            'bagagem' => ['nullable', 'string', 'max:120'],
            'localizador' => ['nullable', 'string', 'max:80'],
            'valor_total' => ['nullable', 'numeric', 'min:0'],
            'observacoes' => ['nullable', 'string'],
            'passageiros' => ['nullable', 'array'],
            'passageiros.*' => ['integer', 'exists:passageiros,id'],
        ];
    }
}
