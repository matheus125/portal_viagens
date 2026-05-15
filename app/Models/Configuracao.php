<?php

namespace App\Models;

use Hcode\DB\Sql;

class Configuracao
{
    public static function all(): array
    {
        return (new Sql())->select("SELECT * FROM configuracoes ORDER BY chave");
    }

    public static function asMap(): array
    {
        $map = [];
        foreach (self::all() as $row) {
            $map[$row['chave']] = $row['valor'];
        }
        return $map;
    }

    public static function saveMany(array $data): void
    {
        $sql = new Sql();

        foreach ($data as $chave => $valor) {
            if ($chave === '_csrf') {
                continue;
            }

            $sql->query("
                INSERT INTO configuracoes (chave, valor, tipo)
                VALUES (:chave, :valor, 'string')
                ON DUPLICATE KEY UPDATE valor = VALUES(valor)
            ", [
                ':chave' => $chave,
                ':valor' => is_array($valor) ? json_encode($valor, JSON_UNESCAPED_UNICODE) : (string) $valor,
            ]);
        }
    }
}

