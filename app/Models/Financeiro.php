<?php

namespace App\Models;

use Hcode\DB\Sql;

class Financeiro
{
    public static function summary(): array
    {
        $row = (new Sql())->select("
            SELECT
                COALESCE(SUM(CASE WHEN tipo = 'Receber' AND status <> 'Cancelado' THEN valor_total ELSE 0 END), 0) AS receber,
                COALESCE(SUM(CASE WHEN tipo = 'Pagar' AND status <> 'Cancelado' THEN valor_total ELSE 0 END), 0) AS pagar,
                COALESCE(SUM(CASE WHEN tipo = 'Reembolso' AND status <> 'Cancelado' THEN valor_total ELSE 0 END), 0) AS reembolsos,
                COALESCE(SUM(CASE WHEN tipo = 'Comissao' AND status <> 'Cancelado' THEN valor_total ELSE 0 END), 0) AS comissoes,
                COALESCE(SUM(CASE WHEN tipo = 'Receber' AND status = 'Pago' THEN valor_total ELSE 0 END), 0) -
                COALESCE(SUM(CASE WHEN tipo IN ('Pagar','Reembolso','Comissao') AND status = 'Pago' THEN valor_total ELSE 0 END), 0) AS lucro
            FROM financeiro
        ");

        return $row[0] ?? ['receber' => 0, 'pagar' => 0, 'reembolsos' => 0, 'comissoes' => 0, 'lucro' => 0];
    }

    public static function listAll(): array
    {
        return (new Sql())->select("
            SELECT f.*, e.razao_social AS empresa, v.origem, v.destino
            FROM financeiro f
            LEFT JOIN empresas e ON e.id = f.empresa_id
            LEFT JOIN viagens v ON v.id = f.viagem_id
            ORDER BY f.created_at DESC
        ");
    }

    public static function empresas(): array
    {
        return (new Sql())->select("SELECT id, razao_social FROM empresas ORDER BY razao_social");
    }

    public static function viagens(): array
    {
        return (new Sql())->select("SELECT id, origem, destino, valor_total FROM viagens ORDER BY created_at DESC");
    }

    public static function create(array $data): void
    {
        (new Sql())->query("
            INSERT INTO financeiro (empresa_id, viagem_id, tipo, centro_custo, descricao, valor_total, data_vencimento, status)
            VALUES (:empresa_id, :viagem_id, :tipo, :centro_custo, :descricao, :valor_total, :data_vencimento, :status)
        ", [
            ':empresa_id' => self::nullableInt($data['empresa_id'] ?? null),
            ':viagem_id' => self::nullableInt($data['viagem_id'] ?? null),
            ':tipo' => $data['tipo'] ?? 'Receber',
            ':centro_custo' => trim($data['centro_custo'] ?? ''),
            ':descricao' => trim($data['descricao'] ?? ''),
            ':valor_total' => self::money($data['valor_total'] ?? 0),
            ':data_vencimento' => !empty($data['data_vencimento']) ? $data['data_vencimento'] : null,
            ':status' => $data['status'] ?? 'Aberto',
        ]);
    }

    public static function markPaid(int $id): void
    {
        (new Sql())->query("UPDATE financeiro SET status = 'Pago', data_pagamento = CURDATE() WHERE id = :id", [
            ':id' => $id,
        ]);
    }

    public static function cancel(int $id): void
    {
        (new Sql())->query("UPDATE financeiro SET status = 'Cancelado' WHERE id = :id", [
            ':id' => $id,
        ]);
    }

    private static function nullableInt($value): ?int
    {
        return $value === null || $value === '' ? null : (int) $value;
    }

    private static function money($value): float
    {
        $value = str_replace(['R$', '.', ','], ['', '', '.'], (string) $value);
        return (float) $value;
    }
}
