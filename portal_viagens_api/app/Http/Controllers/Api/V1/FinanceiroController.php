<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\FinanceiroStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLancamentoFinanceiroRequest;
use App\Http\Resources\LancamentoFinanceiroResource;
use App\Models\LancamentoFinanceiro;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinanceiroController extends Controller
{
    public function summary(): JsonResponse
    {
        $summary = LancamentoFinanceiro::query()
            ->selectRaw("coalesce(sum(case when tipo = 'Receber' and status <> 'Cancelado' then valor_total else 0 end), 0) as receber")
            ->selectRaw("coalesce(sum(case when tipo = 'Pagar' and status <> 'Cancelado' then valor_total else 0 end), 0) as pagar")
            ->selectRaw("coalesce(sum(case when tipo = 'Reembolso' and status <> 'Cancelado' then valor_total else 0 end), 0) as reembolsos")
            ->selectRaw("coalesce(sum(case when tipo = 'Comissao' and status <> 'Cancelado' then valor_total else 0 end), 0) as comissoes")
            ->selectRaw("coalesce(sum(case when tipo = 'Receber' and status = 'Pago' then valor_total else 0 end), 0) - coalesce(sum(case when tipo in ('Pagar','Reembolso','Comissao') and status = 'Pago' then valor_total else 0 end), 0) as lucro")
            ->first();

        return response()->json(['success' => true, 'data' => $summary]);
    }

    public function index(Request $request)
    {
        $query = LancamentoFinanceiro::query()->with(['empresa', 'viagem'])->latest();

        $query->when($request->string('tipo')->toString(), fn ($q, $tipo) => $q->where('tipo', $tipo));
        $query->when($request->string('status')->toString(), fn ($q, $status) => $q->where('status', $status));

        return LancamentoFinanceiroResource::collection($query->paginate($request->integer('per_page', 15)));
    }

    public function store(StoreLancamentoFinanceiroRequest $request): JsonResponse
    {
        $lancamento = LancamentoFinanceiro::create($request->validated());

        return response()->json(['success' => true, 'message' => 'Lancamento cadastrado com sucesso.', 'data' => new LancamentoFinanceiroResource($lancamento)], 201);
    }

    public function pagar(LancamentoFinanceiro $financeiro): JsonResponse
    {
        $financeiro->update(['status' => FinanceiroStatus::Pago, 'data_pagamento' => now()->toDateString()]);

        return response()->json(['success' => true, 'message' => 'Lancamento pago com sucesso.', 'data' => new LancamentoFinanceiroResource($financeiro)]);
    }

    public function cancelar(LancamentoFinanceiro $financeiro): JsonResponse
    {
        $financeiro->update(['status' => FinanceiroStatus::Cancelado]);

        return response()->json(['success' => true, 'message' => 'Lancamento cancelado com sucesso.', 'data' => new LancamentoFinanceiroResource($financeiro)]);
    }
}
