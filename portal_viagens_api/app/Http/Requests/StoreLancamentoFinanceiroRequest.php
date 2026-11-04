<?php

namespace App\Http\Requests;

use App\Enums\FinanceiroStatus;
use App\Enums\FinanceiroTipo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLancamentoFinanceiroRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'empresa_id' => ['nullable', 'exists:empresas,id'],
            'viagem_id' => ['nullable', 'exists:viagens,id'],
            'tipo' => ['required', Rule::enum(FinanceiroTipo::class)],
            'centro_custo' => ['nullable', 'string', 'max:120'],
            'descricao' => ['required', 'string', 'max:220'],
            'valor_total' => ['required', 'numeric', 'min:0'],
            'data_vencimento' => ['nullable', 'date'],
            'status' => ['nullable', Rule::enum(FinanceiroStatus::class)],
        ];
    }
}
