<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrcamentoRequest;
use App\Http\Resources\OrcamentoResource;
use App\Models\Orcamento;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrcamentoController extends Controller
{
    public function index(Request $request)
    {
        $query = Orcamento::query()->with('empresa')->latest();

        $query->when($request->integer('empresa_id'), fn ($q, $empresaId) => $q->where('empresa_id', $empresaId));
        $query->when($request->string('status')->toString(), fn ($q, $status) => $q->where('status', $status));

        return OrcamentoResource::collection($query->paginate($request->integer('per_page', 15)));
    }

    public function store(StoreOrcamentoRequest $request): JsonResponse
    {
        $orcamento = Orcamento::create($request->validated());

        return response()->json(['success' => true, 'message' => 'Orcamento cadastrado com sucesso.', 'data' => new OrcamentoResource($orcamento)], 201);
    }

    public function show(Orcamento $orcamento): OrcamentoResource
    {
        return new OrcamentoResource($orcamento->load('empresa'));
    }

    public function update(StoreOrcamentoRequest $request, Orcamento $orcamento): JsonResponse
    {
        $orcamento->update($request->validated());

        return response()->json(['success' => true, 'message' => 'Orcamento atualizado com sucesso.', 'data' => new OrcamentoResource($orcamento)]);
    }

    public function destroy(Orcamento $orcamento): JsonResponse
    {
        $orcamento->delete();

        return response()->json(null, 204);
    }
}
