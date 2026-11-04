<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePassageiroRequest;
use App\Http\Resources\PassageiroResource;
use App\Models\Passageiro;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PassageiroController extends Controller
{
    public function index(Request $request)
    {
        $query = Passageiro::query()->with('empresa')->latest();

        $query->when($request->integer('empresa_id'), fn ($q, $empresaId) => $q->where('empresa_id', $empresaId));
        $query->when($request->string('status')->toString(), fn ($q, $status) => $q->where('status', $status));
        $query->when($request->string('search')->toString(), fn ($q, $search) => $q->where('nome_passageiros', 'like', "%{$search}%"));

        return PassageiroResource::collection($query->paginate($request->integer('per_page', 15)));
    }

    public function store(StorePassageiroRequest $request): JsonResponse
    {
        $passageiro = Passageiro::create($request->validated());

        return response()->json(['success' => true, 'message' => 'Passageiro cadastrado com sucesso.', 'data' => new PassageiroResource($passageiro)], 201);
    }

    public function show(Passageiro $passageiro): PassageiroResource
    {
        return new PassageiroResource($passageiro->load('empresa'));
    }

    public function update(StorePassageiroRequest $request, Passageiro $passageiro): JsonResponse
    {
        $passageiro->update($request->validated());

        return response()->json(['success' => true, 'message' => 'Passageiro atualizado com sucesso.', 'data' => new PassageiroResource($passageiro)]);
    }

    public function destroy(Passageiro $passageiro): JsonResponse
    {
        $passageiro->delete();

        return response()->json(null, 204);
    }
}
