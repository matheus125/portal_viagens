<?php

namespace Hcode\Model;

use Hcode\DB\Sql;
use Hcode\Model;

class Orcamentos extends Model
{
    const SESSION = "Orcamentos";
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

    public static function lista_orcamentos()
    {
        return (new Sql())->select("
            SELECT o.*, e.razao_social AS empresa
            FROM orcamentos o
            LEFT JOIN empresas e ON e.id = o.empresa_id
            ORDER BY o.created_at DESC
        ");
    }

    public static function lista_orçamentos()
    {
        return self::lista_orcamentos();
    }

    public function get($id)
    {
        $results = (new Sql())->select("SELECT * FROM orcamentos WHERE id = :id", [
            ':id' => $id,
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

    public function salvar()
    {
        try {
            $sql = new Sql();
            $id = $this->getid() ?: null;
            $status = $this->getstatus() ?: 'Pendente';

            $params = [
                ':empresa_id' => self::nullableInt($this->getempresa_id()),
                ':localizador' => $this->getlocalizador(),
                ':status' => $status,
                ':data_emissao' => self::nullableDateTime($this->getdata_emissao()),
                ':origem' => trim((string) $this->getorigem()),
                ':destino' => trim((string) $this->getdestino()),
                ':duracao' => $this->getduracao(),
                ':escalas' => $this->getescalas(),
                ':bagagem' => $this->getbagagem(),
                ':familia' => $this->getfamilia(),
                ':classe' => $this->getclasse(),
                ':companhia' => $this->getcompanhia(),
                ':validade' => self::nullableDateTime($this->getvalidade()),
                ':tarifa' => self::money($this->gettarifa()),
                ':taxa' => self::money($this->gettaxa()),
                ':tx_embarque' => self::money($this->gettx_embarque()),
            ];

            if ($id) {
                $params[':id'] = $id;
                $sql->query("
                    UPDATE orcamentos
                    SET empresa_id = :empresa_id,
                        localizador = :localizador,
                        status = :status,
                        data_emissao = :data_emissao,
                        origem = :origem,
                        destino = :destino,
                        duracao = :duracao,
                        escalas = :escalas,
                        bagagem = :bagagem,
                        familia = :familia,
                        classe = :classe,
                        companhia = :companhia,
                        validade = :validade,
                        tarifa = :tarifa,
                        taxa = :taxa,
                        tx_embarque = :tx_embarque
                    WHERE id = :id
                ", $params);
            } else {
                $sql->query("
                    INSERT INTO orcamentos (
                        empresa_id, localizador, status, data_emissao, origem, destino, duracao,
                        escalas, bagagem, familia, classe, companhia, validade, tarifa, taxa, tx_embarque
                    ) VALUES (
                        :empresa_id, :localizador, :status, :data_emissao, :origem, :destino, :duracao,
                        :escalas, :bagagem, :familia, :classe, :companhia, :validade, :tarifa, :taxa, :tx_embarque
                    )
                ", $params);
                $id = $sql->lastInsertId();
            }

            $results = $sql->select("SELECT * FROM orcamentos WHERE id = :id", [':id' => $id]);
            if (isset($results[0])) {
                $this->setData($results[0]);
            }

            return [
                'success' => true,
                'status' => 'success',
                'message' => 'Orcamento salvo com sucesso.',
                'data' => $results[0] ?? [],
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'status' => 'error',
                'message' => 'Erro ao salvar orcamento: ' . $e->getMessage(),
            ];
        }
    }

    public function delete($id = null)
    {
        (new Sql())->query("DELETE FROM orcamentos WHERE id = :id", [
            ':id' => $id ?: $this->getid(),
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

    private static function nullableDateTime($value): ?string
    {
        return empty($value) ? null : str_replace('T', ' ', (string) $value);
    }

    private static function money($value): float
    {
        $value = str_replace(['R$', '.', ','], ['', '', '.'], (string) $value);
        return (float) $value;
    }
}
