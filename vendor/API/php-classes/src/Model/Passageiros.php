<?php

namespace Hcode\Model;

use Hcode\DB\Sql;
use Hcode\Model;

class Passageiros extends Model
{
    const SESSION = "Passageiros";
    const ERROR = "UserError";
    const ERROR_REGISTER = "UserErrorRegister";
    const SUCCESS = "UserSucesss";

    public static function getFromSession()
    {
        $user = new User();

        if (isset($_SESSION[User::SESSION]) && (int) $_SESSION[User::SESSION]['iduser'] > 0) {
            $user->setData($_SESSION[User::SESSION]);
        }

        return $user;
    }

    public static function lista_passageiros()
    {
        return (new Sql())->select("
            SELECT p.*, e.razao_social AS empresa
            FROM passageiros p
            LEFT JOIN empresas e ON e.id = p.empresa_id
            ORDER BY p.nome_passageiros
        ");
    }

    public function get($id_passageiros)
    {
        $results = (new Sql())->select("SELECT * FROM passageiros WHERE id_passageiros = :id", [
            ':id' => $id_passageiros,
        ]);

        if (isset($results[0])) {
            $this->setData($results[0]);
        }
    }

    public static function verifyLogin($inadmin = true)
    {
        if (!User::checkLogin($inadmin)) {
            if ($inadmin) {
                header("Location: " . (\function_exists('appUrl') ? \appUrl('/admin/login/') : '/admin/login/'));
            } else {
                header("Location: " . (\function_exists('appUrl') ? \appUrl('/login/') : '/login/'));
            }
            exit;
        }
    }

    public static function checkLogin($inadmin = true)
    {
        if (
            !isset($_SESSION[User::SESSION])
            ||
            !$_SESSION[User::SESSION]
            ||
            !(int) $_SESSION[User::SESSION]["iduser"] > 0
        ) {
            return false;
        }

        if ($inadmin === true && (bool) $_SESSION[User::SESSION]['inadmin'] === true) {
            return true;
        }

        if ($inadmin === false) {
            return true;
        }

        return false;
    }

    public function salvar_orcamentos()
    {
        if (!filter_var($this->getemail(), FILTER_VALIDATE_EMAIL)) {
            throw new \Exception("Email invalido. Informe um endereco valido.");
        }

        try {
            $sql = new Sql();
            $id = $this->getid_passageiros() ?: null;

            $params = [
                ':empresa_id' => self::nullableInt($this->getempresa_id()),
                ':orcamento_id' => self::nullableInt($this->getorcamento_id()),
                ':nome_passageiros' => trim((string) $this->getnome_passageiros()),
                ':cpf' => $this->getcpf() ?: null,
                ':rg' => $this->getrg(),
                ':data_nascimento' => $this->getdata_nascimento() ?: null,
                ':sexo' => $this->getsexo(),
                ':telefone' => $this->gettelefone(),
                ':email' => $this->getemail(),
                ':cargo' => $this->getcargo(),
                ':assento' => $this->getassento(),
                ':valor' => self::money($this->getvalor()),
                ':status' => $this->getstatus() ?: 'Ativo',
            ];

            if ($id) {
                $params[':id_passageiros'] = $id;
                $sql->query("
                    UPDATE passageiros
                    SET empresa_id = :empresa_id,
                        orcamento_id = :orcamento_id,
                        nome_passageiros = :nome_passageiros,
                        cpf = :cpf,
                        rg = :rg,
                        data_nascimento = :data_nascimento,
                        sexo = :sexo,
                        telefone = :telefone,
                        email = :email,
                        cargo = :cargo,
                        assento = :assento,
                        valor = :valor,
                        status = :status
                    WHERE id_passageiros = :id_passageiros
                ", $params);
            } else {
                $sql->query("
                    INSERT INTO passageiros (
                        empresa_id, orcamento_id, nome_passageiros, cpf, rg, data_nascimento,
                        sexo, telefone, email, cargo, assento, valor, status
                    ) VALUES (
                        :empresa_id, :orcamento_id, :nome_passageiros, :cpf, :rg, :data_nascimento,
                        :sexo, :telefone, :email, :cargo, :assento, :valor, :status
                    )
                ", $params);
                $id = $sql->lastInsertId();
            }

            $results = $sql->select("SELECT * FROM passageiros WHERE id_passageiros = :id", [
                ':id' => $id,
            ]);

            if (isset($results[0])) {
                $this->setData($results[0]);
            }
        } catch (\PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                throw new \Exception("CPF ou Email ja cadastrado. Use outro.");
            }

            throw new \Exception("Erro ao salvar passageiro: " . $e->getMessage());
        }
    }

    public function salvar_orçamentos()
    {
        return $this->salvar_orcamentos();
    }

    public function delete($id_passageiros = null)
    {
        (new Sql())->query("DELETE FROM passageiros WHERE id_passageiros = :id", [
            ':id' => $id_passageiros ?: $this->getid_passageiros(),
        ]);
    }

    public static function setError($msg)
    {
        $_SESSION[self::ERROR] = $msg;
    }

    public static function getError()
    {
        $msg = (isset($_SESSION[self::ERROR]) && $_SESSION[self::ERROR]) ? $_SESSION[self::ERROR] : '';
        self::clearError();
        return $msg;
    }

    public static function clearError()
    {
        $_SESSION[self::ERROR] = null;
    }

    public static function setSuccess($msg)
    {
        $_SESSION[self::SUCCESS] = $msg;
    }

    public static function getSuccess()
    {
        $msg = (isset($_SESSION[self::SUCCESS]) && $_SESSION[self::SUCCESS]) ? $_SESSION[self::SUCCESS] : '';
        self::clearSuccess();
        return $msg;
    }

    public static function clearSuccess()
    {
        $_SESSION[self::SUCCESS] = null;
    }

    public static function setErrorRegister($msg)
    {
        $_SESSION[self::ERROR_REGISTER] = $msg;
    }

    public static function getErrorRegister()
    {
        $msg = (isset($_SESSION[self::ERROR_REGISTER]) && $_SESSION[self::ERROR_REGISTER]) ? $_SESSION[self::ERROR_REGISTER] : '';
        self::clearErrorRegister();
        return $msg;
    }

    public static function clearErrorRegister()
    {
        $_SESSION[self::ERROR_REGISTER] = null;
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
