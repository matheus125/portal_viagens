<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\FinanceiroStatus;
use App\Enums\FinanceiroTipo;
use App\Enums\ViagemStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreViagemRequest;
use App\Http\Resources\ViagemResource;
use App\Models\Emissao;
use App\Models\LancamentoFinanceiro;
use App\Models\Viagem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ViagemController extends Controller
{
    public function index(Request $request)
    {
        $query = Viagem::query()->with(['empresa', 'orcamento'])->latest();

        $query->when($request->integer('empresa_id'), fn ($q, $empresaId) => $q->where('empresa_id', $empresaId));
        $query->when($request->string('status')->toString(), fn ($q, $status) => $q->where('status', $status));

        return ViagemResource::collection($query->paginate($request->integer('per_page', 15)));
    }

    public function store(StoreViagemRequest $request): JsonResponse
    {
        $viagem = DB::transaction(function () use ($request): Viagem {
            $data = $request->validated();
            $passageiros = $data['passageiros'] ?? [];
            unset($data['passageiros']);

            $data['consultor_id'] = $request->user()->id;
            $data['status'] = ViagemStatus::Solicitacao;

            $viagem = Viagem::create($data);
            $viagem->passageiros()->syncWithPivotValues($passageiros, ['valor' => $viagem->valor_total]);

            return $viagem;
        });

        return response()->json(['success' => true, 'message' => 'Viagem cadastrada com sucesso.', 'data' => new ViagemResource($viagem->load(['empresa', 'orcamento', 'passageiros']))], 201);
    }

    public function show(Viagem $viagem): ViagemResource
    {
        return new ViagemResource($viagem->load(['empresa', 'orcamento', 'passageiros', 'lancamentosFinanceiros', 'emissoes']));
    }

    public function analisar(Viagem $viagem): JsonResponse
    {
        return $this->changeStatus($viagem, ViagemStatus::EmAnalise);
    }

    public function aprovar(Viagem $viagem): JsonResponse
    {
        return $this->changeStatus($viagem, ViagemStatus::Aprovada);
    }

    public function cancelar(Viagem $viagem): JsonResponse
    {
        return $this->changeStatus($viagem, ViagemStatus::Cancelada);
    }

    public function validarFinanceiro(Viagem $viagem): JsonResponse
    {
        LancamentoFinanceiro::firstOrCreate(
            ['viagem_id' => $viagem->id, 'tipo' => FinanceiroTipo::Receber],
            [
                'empresa_id' => $viagem->empresa_id,
                'centro_custo' => $viagem->empresa?->orgao ?: 'Viagens corporativas',
                'descricao' => 'Viagem '.$viagem->origem.' x '.$viagem->destino,
                'valor_total' => $viagem->valor_total,
                'data_vencimento' => now()->toDateString(),
                'status' => FinanceiroStatus::Aberto,
            ],
        );

        return response()->json(['success' => true, 'message' => 'Financeiro validado com sucesso.', 'data' => new ViagemResource($viagem->fresh()->load('lancamentosFinanceiros'))]);
    }

    public function emitir(Request $request, Viagem $viagem): JsonResponse
    {
        DB::transaction(function () use ($request, $viagem): void {
            if (! $viagem->emissoes()->exists()) {
                $ticket = 'TKT'.now()->format('ymd').str_pad((string) $viagem->id, 5, '0', STR_PAD_LEFT);

                Emissao::create([
                    'viagem_id' => $viagem->id,
                    'localizador' => $viagem->localizador ?: 'CNF'.str_pad((string) $viagem->id, 6, '0', STR_PAD_LEFT),
                    'ticket' => $ticket,
                    'qr_code' => 'VIAGEM-'.$viagem->id.'-'.$ticket,
                    'emitido_por' => $request->user()->id,
                ]);

                $viagem->passageiros()->pluck('passageiros.id')->each(
                    fn (int $passageiroId) => $viagem->passageiros()->updateExistingPivot($passageiroId, ['ticket' => $ticket])
                );
            }

            $viagem->update(['status' => ViagemStatus::Emitida]);
        });

        return response()->json(['success' => true, 'message' => 'Viagem emitida com sucesso.', 'data' => new ViagemResource($viagem->fresh()->load(['emissoes', 'passageiros']))]);
    }

    private function changeStatus(Viagem $viagem, ViagemStatus $status): JsonResponse
    {
        $viagem->update(['status' => $status]);

        return response()->json(['success' => true, 'message' => 'Status atualizado com sucesso.', 'data' => new ViagemResource($viagem)]);
    }
}
