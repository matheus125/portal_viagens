<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmpresaRequest;
use App\Http\Resources\EmpresaResource;
use App\Models\Empresa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    public function index(Request $request)
    {
        $query = Empresa::query()->latest();

        $query->when($request->string('status')->toString(), fn ($q, $status) => $q->where('status', $status));
        $query->when($request->string('search')->toString(), fn ($q, $search) => $q->where('razao_social', 'like', "%{$search}%"));

        return EmpresaResource::collection($query->paginate($request->integer('per_page', 15)));
    }

    public function store(StoreEmpresaRequest $request): JsonResponse
    {
        $empresa = Empresa::create($request->validated());

        return response()->json(['success' => true, 'message' => 'Empresa cadastrada com sucesso.', 'data' => new EmpresaResource($empresa)], 201);
    }

    public function show(Empresa $empresa): EmpresaResource
    {
        return new EmpresaResource($empresa);
    }

    public function update(StoreEmpresaRequest $request, Empresa $empresa): JsonResponse
    {
        $empresa->update($request->validated());

        return response()->json(['success' => true, 'message' => 'Empresa atualizada com sucesso.', 'data' => new EmpresaResource($empresa)]);
    }

    public function destroy(Empresa $empresa): JsonResponse
    {
        $empresa->delete();

        return response()->json(null, 204);
    }
}
