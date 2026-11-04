<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use App\Models\LancamentoFinanceiro;
use App\Models\Passageiro;
use App\Models\Viagem;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'total_viagens' => Viagem::count(),
                'total_passageiros' => Passageiro::count(),
                'viagens_pendentes' => Viagem::whereIn('status', ['Solicitacao', 'Em analise', 'Aprovada'])->count(),
                'empresas_ativas' => Empresa::where('status', 'Ativa')->count(),
                'total_financeiro' => LancamentoFinanceiro::where('status', '<>', 'Cancelado')->sum('valor_total'),
                'status_viagens' => Viagem::select('status', DB::raw('count(*) as total'))->groupBy('status')->get(),
            ],
        ]);
    }
}
