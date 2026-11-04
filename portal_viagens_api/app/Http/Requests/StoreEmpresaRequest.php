<?php

namespace App\Http\Requests;

use App\Enums\EmpresaStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmpresaRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'razao_social' => ['required', 'string', 'max:180'],
            'nome_fantasia' => ['nullable', 'string', 'max:180'],
            'cnpj' => ['nullable', 'string', 'max:18', Rule::unique('empresas', 'cnpj')->ignore($this->route('empresa'))],
            'codigo_empresa' => ['nullable', 'string', 'max:30'],
            'orgao' => ['nullable', 'string', 'max:160'],
            'contrato' => ['nullable', 'string', 'max:80'],
            'responsavel' => ['nullable', 'string', 'max:160'],
            'telefone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:160'],
            'endereco' => ['nullable', 'string', 'max:220'],
            'cidade' => ['nullable', 'string', 'max:120'],
            'uf' => ['nullable', 'string', 'size:2'],
            'numero_os' => ['nullable', 'string', 'max:60'],
            'status_os' => ['nullable', 'string', 'max:80'],
            'consultor' => ['nullable', 'string', 'max:160'],
            'local_servico' => ['nullable', 'string', 'max:180'],
            'centro_custo' => ['nullable', 'string', 'max:120'],
            'limite_orcamento' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', Rule::enum(EmpresaStatus::class)],
        ];
    }
}
