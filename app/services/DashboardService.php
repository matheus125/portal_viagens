<?php

namespace App\Services;

use Hcode\DB\Sql;

class DashboardService
{
    public static function summary(): array
    {
        $defaults = [
            'total_viagens' => 0,
            'total_passageiros' => 0,
            'viagens_emitidas_hoje' => 0,
            'viagens_pendentes' => 0,
            'total_financeiro' => 0,
            'empresas_ativas' => 0,
            'passagens_mes' => 0,
            'cancelamentos' => 0,
            'viagens_por_mes' => [],
            'gastos_mensais' => [],
            'status_viagens' => [],
            'alertas' => [],
        ];

        try {
            $sql = new Sql();

            $counts = $sql->select("
                SELECT
                    (SELECT COUNT(*) FROM viagens) AS total_viagens,
                    (SELECT COUNT(*) FROM passageiros) AS total_passageiros,
                    (SELECT COUNT(*) FROM viagens WHERE DATE(data_ida) = CURDATE() AND status = 'Emitida') AS viagens_emitidas_hoje,
                    (SELECT COUNT(*) FROM viagens WHERE status IN ('Solicitacao', 'Em analise', 'Aprovada')) AS viagens_pendentes,
                    (SELECT COALESCE(SUM(valor_total), 0) FROM financeiro WHERE status <> 'Cancelado') AS total_financeiro,
                    (SELECT COUNT(*) FROM empresas WHERE status = 'Ativa') AS empresas_ativas,
                    (SELECT COUNT(*) FROM emissoes WHERE MONTH(data_emissao) = MONTH(CURDATE()) AND YEAR(data_emissao) = YEAR(CURDATE())) AS passagens_mes,
                    (SELECT COUNT(*) FROM viagens WHERE status = 'Cancelada') AS cancelamentos
            ");

            $defaults = array_merge($defaults, $counts[0] ?? []);

            $defaults['viagens_por_mes'] = $sql->select("
                SELECT DATE_FORMAT(data_ida, '%Y-%m') AS mes, COUNT(*) AS total
                FROM viagens
                WHERE data_ida IS NOT NULL
                GROUP BY DATE_FORMAT(data_ida, '%Y-%m')
                ORDER BY mes DESC
                LIMIT 12
            ");

            $defaults['gastos_mensais'] = $sql->select("
                SELECT DATE_FORMAT(data_vencimento, '%Y-%m') AS mes, COALESCE(SUM(valor_total), 0) AS total
                FROM financeiro
                WHERE data_vencimento IS NOT NULL
                GROUP BY DATE_FORMAT(data_vencimento, '%Y-%m')
                ORDER BY mes DESC
                LIMIT 12
            ");

            $defaults['status_viagens'] = $sql->select("
                SELECT status, COUNT(*) AS total
                FROM viagens
                GROUP BY status
                ORDER BY total DESC
            ");

            $defaults['alertas'] = $sql->select("
                SELECT titulo, tipo, data_referencia
                FROM alertas_operacionais
                WHERE resolvido = 0
                ORDER BY data_referencia ASC
                LIMIT 6
            ");
        } catch (\Throwable $e) {
            $defaults['alertas'][] = [
                'titulo' => 'Banco de dados ainda nao inicializado.',
                'tipo' => 'Sistema',
                'data_referencia' => date('Y-m-d'),
            ];
        }

        return $defaults;
    }
}

