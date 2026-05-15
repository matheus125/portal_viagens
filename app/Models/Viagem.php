<?php

namespace App\Models;

use Hcode\DB\Sql;

class Viagem
{
    public static function listAll(): array
    {
        $sql = new Sql();

        return $sql->select("
            SELECT
                v.*,
                e.razao_social AS empresa,
                e.orgao,
                o.localizador AS orcamento_localizador,
                COUNT(vp.passageiro_id) AS total_passageiros
            FROM viagens v
            LEFT JOIN empresas e ON e.id = v.empresa_id
            LEFT JOIN orcamentos o ON o.id = v.orcamento_id
            LEFT JOIN viagem_passageiros vp ON vp.viagem_id = v.id
            GROUP BY v.id
            ORDER BY v.created_at DESC
        ");
    }

    public static function get(int $id): ?array
    {
        $sql = new Sql();
        $result = $sql->select("
            SELECT
                v.*,
                e.razao_social AS empresa,
                e.nome_fantasia,
                e.cnpj,
                e.orgao,
                e.contrato,
                e.responsavel,
                e.telefone AS empresa_telefone,
                e.email AS empresa_email,
                o.localizador AS orcamento_localizador,
                o.status AS orcamento_status,
                o.data_emissao AS orcamento_data_emissao,
                o.duracao AS orcamento_duracao,
                o.escalas AS orcamento_escalas,
                o.bagagem AS orcamento_bagagem,
                o.familia AS orcamento_familia,
                o.classe AS orcamento_classe,
                o.companhia AS orcamento_companhia,
                o.tarifa AS orcamento_tarifa,
                o.taxa AS orcamento_taxa,
                o.tx_embarque AS orcamento_tx_embarque,
                o.total AS orcamento_total
            FROM viagens v
            LEFT JOIN empresas e ON e.id = v.empresa_id
            LEFT JOIN orcamentos o ON o.id = v.orcamento_id
            WHERE v.id = :id
        ", [':id' => $id]);

        return $result[0] ?? null;
    }

    public static function passengers(int $id): array
    {
        $sql = new Sql();

        return $sql->select("
            SELECT p.*, vp.assento, vp.ticket, vp.valor
            FROM viagem_passageiros vp
            JOIN passageiros p ON p.id_passageiros = vp.passageiro_id
            WHERE vp.viagem_id = :id
            ORDER BY p.nome_passageiros
        ", [':id' => $id]);
    }

    public static function financialEntries(int $id): array
    {
        $sql = new Sql();

        return $sql->select("
            SELECT *
            FROM financeiro
            WHERE viagem_id = :id
            ORDER BY created_at DESC
        ", [':id' => $id]);
    }

    public static function emissions(int $id): array
    {
        $sql = new Sql();

        return $sql->select("
            SELECT *
            FROM emissoes
            WHERE viagem_id = :id
            ORDER BY data_emissao DESC
        ", [':id' => $id]);
    }

    public static function create(array $data): int
    {
        $sql = new Sql();
        $sql->beginTransaction();

        try {
            $sql->query("
                INSERT INTO viagens (
                    empresa_id, orcamento_id, consultor_id, origem, destino, data_ida, data_volta,
                    companhia, classe, escalas, bagagem, localizador, status, valor_total, observacoes
                ) VALUES (
                    :empresa_id, :orcamento_id, :consultor_id, :origem, :destino, :data_ida, :data_volta,
                    :companhia, :classe, :escalas, :bagagem, :localizador, 'Solicitacao', :valor_total, :observacoes
                )
            ", [
                ':empresa_id' => self::nullableInt($data['empresa_id'] ?? null),
                ':orcamento_id' => self::nullableInt($data['orcamento_id'] ?? null),
                ':consultor_id' => self::nullableInt($data['consultor_id'] ?? null),
                ':origem' => trim($data['origem'] ?? ''),
                ':destino' => trim($data['destino'] ?? ''),
                ':data_ida' => self::nullableDateTime($data['data_ida'] ?? null),
                ':data_volta' => self::nullableDateTime($data['data_volta'] ?? null),
                ':companhia' => trim($data['companhia'] ?? ''),
                ':classe' => trim($data['classe'] ?? ''),
                ':escalas' => trim($data['escalas'] ?? ''),
                ':bagagem' => trim($data['bagagem'] ?? ''),
                ':localizador' => trim($data['localizador'] ?? ''),
                ':valor_total' => self::money($data['valor_total'] ?? 0),
                ':observacoes' => trim($data['observacoes'] ?? ''),
            ]);

            $id = (int) $sql->lastInsertId();

            foreach ((array) ($data['passageiros'] ?? []) as $passageiroId) {
                $sql->query("
                    INSERT INTO viagem_passageiros (viagem_id, passageiro_id, valor)
                    VALUES (:viagem_id, :passageiro_id, :valor)
                ", [
                    ':viagem_id' => $id,
                    ':passageiro_id' => (int) $passageiroId,
                    ':valor' => self::money($data['valor_total'] ?? 0),
                ]);
            }

            $sql->commit();
            return $id;
        } catch (\Throwable $e) {
            $sql->rollBack();
            throw $e;
        }
    }

    public static function changeStatus(int $id, string $status): void
    {
        $allowed = ['Solicitacao', 'Em analise', 'Aprovada', 'Emitida', 'Cancelada', 'Finalizada'];
        if (!in_array($status, $allowed, true)) {
            throw new \InvalidArgumentException('Status de viagem invalido.');
        }

        $sql = new Sql();
        $sql->query("UPDATE viagens SET status = :status WHERE id = :id", [
            ':status' => $status,
            ':id' => $id,
        ]);
    }

    public static function validateFinance(int $id): void
    {
        $viagem = self::get($id);
        if (!$viagem) {
            throw new \RuntimeException('Viagem nao encontrada.');
        }

        $sql = new Sql();
        $exists = $sql->select("SELECT id FROM financeiro WHERE viagem_id = :id AND tipo = 'Receber' LIMIT 1", [
            ':id' => $id,
        ]);

        if (!$exists) {
            $sql->query("
                INSERT INTO financeiro (empresa_id, viagem_id, tipo, centro_custo, descricao, valor_total, data_vencimento, status)
                VALUES (:empresa_id, :viagem_id, 'Receber', :centro_custo, :descricao, :valor_total, CURDATE(), 'Aberto')
            ", [
                ':empresa_id' => $viagem['empresa_id'],
                ':viagem_id' => $id,
                ':centro_custo' => $viagem['orgao'] ?: 'Viagens corporativas',
                ':descricao' => 'Viagem ' . $viagem['origem'] . ' x ' . $viagem['destino'],
                ':valor_total' => $viagem['valor_total'],
            ]);
        }
    }

    public static function emit(int $id, int $userId): void
    {
        $viagem = self::get($id);
        if (!$viagem) {
            throw new \RuntimeException('Viagem nao encontrada.');
        }

        $sql = new Sql();
        $sql->beginTransaction();

        try {
            $emission = $sql->select("SELECT id FROM emissoes WHERE viagem_id = :id LIMIT 1", [':id' => $id]);

            if (!$emission) {
                $localizador = $viagem['localizador'] ?: ('CNF' . str_pad((string) $id, 6, '0', STR_PAD_LEFT));
                $ticket = 'TKT' . date('ymd') . str_pad((string) $id, 5, '0', STR_PAD_LEFT);

                $sql->query("
                    INSERT INTO emissoes (viagem_id, localizador, ticket, qr_code, emitido_por)
                    VALUES (:viagem_id, :localizador, :ticket, :qr_code, :emitido_por)
                ", [
                    ':viagem_id' => $id,
                    ':localizador' => $localizador,
                    ':ticket' => $ticket,
                    ':qr_code' => 'VIAGEM-' . $id . '-' . $ticket,
                    ':emitido_por' => $userId ?: null,
                ]);

                $sql->query("
                    UPDATE viagem_passageiros
                    SET ticket = COALESCE(ticket, :ticket)
                    WHERE viagem_id = :viagem_id
                ", [
                    ':ticket' => $ticket,
                    ':viagem_id' => $id,
                ]);
            }

            $sql->query("UPDATE viagens SET status = 'Emitida' WHERE id = :id", [':id' => $id]);
            $sql->commit();
        } catch (\Throwable $e) {
            $sql->rollBack();
            throw $e;
        }
    }

    public static function empresas(): array
    {
        return (new Sql())->select("SELECT id, razao_social, orgao FROM empresas WHERE status = 'Ativa' ORDER BY razao_social");
    }

    public static function passageiros(): array
    {
        return (new Sql())->select("SELECT id_passageiros, nome_passageiros, email FROM passageiros WHERE status = 'Ativo' ORDER BY nome_passageiros");
    }

    public static function orcamentos(): array
    {
        return (new Sql())->select("SELECT id, localizador, origem, destino, total FROM orcamentos ORDER BY created_at DESC");
    }

    private static function nullableInt($value): ?int
    {
        return $value === null || $value === '' ? null : (int) $value;
    }

    private static function nullableDateTime($value): ?string
    {
        return empty($value) ? null : str_replace('T', ' ', $value);
    }

    private static function money($value): float
    {
        $value = str_replace(['R$', '.', ','], ['', '', '.'], (string) $value);
        return (float) $value;
    }
}
