<?php

namespace Hcode\Model;

use \Hcode\DB\Sql;
use \Hcode\Model;

class Colaboradores extends Model
{
    const SESSION = "Colaboradores";
    const ERROR = "UserError";
    const ERROR_REGISTER = "UserErrorRegister";
    const SUCCESS = "UserSucesss";
    public static function getFromSession()
    {

        $user = new User();

        if (isset($_SESSION[User::SESSION]) && (int)$_SESSION[User::SESSION]['iduser'] > 0) {

            $user->setData($_SESSION[User::SESSION]);
        }

        return $user;
    }

    public static function lista_contato()
    {

        $sql = new Sql();

        return $sql->select("
            SELECT
                id,
                CONCAT(razao_social, IF(orgao IS NULL OR orgao = '', '', CONCAT(' - ', orgao))) AS informacoes_gerais,
                CONCAT('Contrato ', COALESCE(contrato, ''), IF(numero_os IS NULL OR numero_os = '', '', CONCAT(' / OS ', numero_os))) AS informacoes_os,
                razao_social,
                nome_fantasia,
                cnpj,
                codigo_empresa,
                orgao,
                contrato,
                responsavel,
                telefone,
                email,
                endereco,
                cidade,
                uf,
                numero_os,
                status_os,
                consultor,
                local_servico,
                centro_custo,
                limite_orcamento,
                status
            FROM empresas
            ORDER BY razao_social
        ");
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
            !(int)$_SESSION[User::SESSION]["iduser"] > 0
        ) {
            //Não está logado
            return false;
        } else {

            if ($inadmin === true && (bool)$_SESSION[User::SESSION]['inadmin'] === true) {

                return true;
            } else if ($inadmin === false) {

                return true;
            } else {

                return false;
            }
        }
    }

    public function salvar_contato_empresa()
    {
        $sql = new Sql();

        $id = $this->getid();
        $empresa = $this->getempresa() ?: $this->getrazao_social();
        $status = $this->getstatus() ?: 'Ativa';

        if ($id) {
            $sql->query("
                UPDATE empresas
                SET razao_social = :razao_social,
                    nome_fantasia = :nome_fantasia,
                    cnpj = :cnpj,
                    codigo_empresa = :codigo_empresa,
                    orgao = :orgao,
                    contrato = :contrato,
                    responsavel = :responsavel,
                    telefone = :telefone,
                    email = :email,
                    endereco = :endereco,
                    cidade = :cidade,
                    uf = :uf,
                    numero_os = :numero_os,
                    status_os = :status_os,
                    consultor = :consultor,
                    local_servico = :local_servico,
                    centro_custo = :centro_custo,
                    limite_orcamento = :limite_orcamento,
                    status = :status
                WHERE id = :id
            ", [
                ':id' => $id,
                ':razao_social' => $empresa,
                ':nome_fantasia' => $this->getnome_fantasia() ?: $empresa,
                ':cnpj' => $this->getcnpj() ?: null,
                ':codigo_empresa' => $this->getcodigo_empresa(),
                ':orgao' => $this->getorgao(),
                ':contrato' => $this->getcontrato(),
                ':responsavel' => $this->getresponsavel() ?: $this->getconsultor(),
                ':telefone' => $this->gettelefone(),
                ':email' => $this->getemail(),
                ':endereco' => $this->getendereco(),
                ':cidade' => $this->getcidade(),
                ':uf' => $this->getuf(),
                ':numero_os' => $this->getnumero_os(),
                ':status_os' => $this->getstatus_os(),
                ':consultor' => $this->getconsultor(),
                ':local_servico' => $this->getlocal_servico(),
                ':centro_custo' => $this->getcentro_custo(),
                ':limite_orcamento' => self::money($this->getlimite_orcamento()),
                ':status' => $status,
            ]);
        } else {
            $sql->query("
                INSERT INTO empresas (
                    razao_social, nome_fantasia, cnpj, codigo_empresa, orgao, contrato,
                    responsavel, telefone, email, endereco, cidade, uf, numero_os, status_os,
                    consultor, local_servico, centro_custo, limite_orcamento, status
                ) VALUES (
                    :razao_social, :nome_fantasia, :cnpj, :codigo_empresa, :orgao, :contrato,
                    :responsavel, :telefone, :email, :endereco, :cidade, :uf, :numero_os, :status_os,
                    :consultor, :local_servico, :centro_custo, :limite_orcamento, :status
                )
            ", [
                ':razao_social' => $empresa,
                ':nome_fantasia' => $this->getnome_fantasia() ?: $empresa,
                ':cnpj' => $this->getcnpj() ?: null,
                ':codigo_empresa' => $this->getcodigo_empresa(),
                ':orgao' => $this->getorgao(),
                ':contrato' => $this->getcontrato(),
                ':responsavel' => $this->getresponsavel() ?: $this->getconsultor(),
                ':telefone' => $this->gettelefone(),
                ':email' => $this->getemail(),
                ':endereco' => $this->getendereco(),
                ':cidade' => $this->getcidade(),
                ':uf' => $this->getuf(),
                ':numero_os' => $this->getnumero_os(),
                ':status_os' => $this->getstatus_os(),
                ':consultor' => $this->getconsultor(),
                ':local_servico' => $this->getlocal_servico(),
                ':centro_custo' => $this->getcentro_custo(),
                ':limite_orcamento' => self::money($this->getlimite_orcamento()),
                ':status' => $status,
            ]);
            $id = $sql->lastInsertId();
        }

        $results = $sql->select("SELECT * FROM empresas WHERE id = :id", [':id' => $id]);

        if (isset($results[0])) {
            $this->setData($results[0]);
        }
    }

    public function get($id)
    {
        $results = (new Sql())->select("SELECT *, razao_social AS empresa FROM empresas WHERE id = :id", [
            ':id' => $id,
        ]);

        if (isset($results[0])) {
            $this->setData($results[0]);
        }
    }

    public function delete($id = null)
    {
        (new Sql())->query("DELETE FROM empresas WHERE id = :id", [
            ':id' => $id ?: $this->getid(),
        ]);
    }

    private static function money($value): float
    {
        $value = str_replace(['R$', '.', ','], ['', '', '.'], (string) $value);
        return (float) $value;
    }


    public static function setError($msg)
    {

        $_SESSION[Colaboradores::ERROR] = $msg;
    }

    public static function getError()
    {

        $msg = (isset($_SESSION[User::ERROR]) && $_SESSION[User::ERROR]) ? $_SESSION[User::ERROR] : '';

        User::clearError();

        return $msg;
    }

    public static function clearError()
    {

        $_SESSION[User::ERROR] = NULL;
    }

    public static function setSuccess($msg)
    {

        $_SESSION[User::SUCCESS] = $msg;
    }

    public static function getSuccess()
    {

        $msg = (isset($_SESSION[User::SUCCESS]) && $_SESSION[User::SUCCESS]) ? $_SESSION[User::SUCCESS] : '';

        User::clearSuccess();

        return $msg;
    }

    public static function clearSuccess()
    {

        $_SESSION[User::SUCCESS] = NULL;
    }

    public static function setErrorRegister($msg)
    {

        $_SESSION[User::ERROR_REGISTER] = $msg;
    }

    public static function getErrorRegister()
    {

        $msg = (isset($_SESSION[User::ERROR_REGISTER]) && $_SESSION[User::ERROR_REGISTER]) ? $_SESSION[User::ERROR_REGISTER] : '';

        User::clearErrorRegister();

        return $msg;
    }

    public static function clearErrorRegister()
    {

        $_SESSION[User::ERROR_REGISTER] = NULL;
    }
}
