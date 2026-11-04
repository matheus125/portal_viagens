<?php

namespace App\Http\Requests;

use App\Enums\PassageiroStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePassageiroRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'empresa_id' => ['nullable', 'exists:empresas,id'],
            'orcamento_id' => ['nullable', 'exists:orcamentos,id'],
            'nome_passageiros' => ['required', 'string', 'max:180'],
            'cpf' => ['nullable', 'string', 'max:14', Rule::unique('passageiros', 'cpf')->ignore($this->route('passageiro'))],
            'rg' => ['nullable', 'string', 'max:30'],
            'data_nascimento' => ['nullable', 'date'],
            'sexo' => ['nullable', 'string', 'max:30'],
            'telefone' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:160'],
            'cargo' => ['nullable', 'string', 'max:120'],
            'assento' => ['nullable', 'string', 'max:20'],
            'valor' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', Rule::enum(PassageiroStatus::class)],
        ];
    }
}
