<?php

namespace App\Models;

use Hcode\DB\Sql;

class Relatorio
{
    public static function viagens(): array
    {
        return (new Sql())->select("
            SELECT v.id, e.razao_social AS empresa, v.origem, v.destino, v.data_ida, v.status, v.valor_total
            FROM viagens v
            LEFT JOIN empresas e ON e.id = v.empresa_id
            ORDER BY v.data_ida DESC, v.created_at DESC
        ");
    }

    public static function financeiroPorEmpresa(): array
    {
        return (new Sql())->select("
            SELECT e.razao_social AS empresa, f.tipo, f.status, COALESCE(SUM(f.valor_total), 0) AS total
            FROM financeiro f
            LEFT JOIN empresas e ON e.id = f.empresa_id
            GROUP BY e.razao_social, f.tipo, f.status
            ORDER BY total DESC
        ");
    }

    public static function gastosPorDestino(): array
    {
        return (new Sql())->select("
            SELECT destino, COUNT(*) AS viagens, COALESCE(SUM(valor_total), 0) AS total
            FROM viagens
            GROUP BY destino
            ORDER BY total DESC
        ");
    }

    public static function cancelamentos(): array
    {
        return (new Sql())->select("
            SELECT id, origem, destino, data_ida, valor_total, updated_at
            FROM viagens
            WHERE status = 'Cancelada'
            ORDER BY updated_at DESC
        ");
    }
}

