<?php
// Funcionario.php
require_once __DIR__."/../conexao/conexao.php";

class Funcionario{

    /* CADASTRAR FUNCIONÁRIO */
    public function cadastrar($id_usuario, $nome, $cpf, $email,
                              $telefone, $cargo, $salario, $ativo){
        global $conexao;
        $sql = "INSERT INTO funcionarios
                    (id_usuario, nome, cpf, email, telefone, cargo, salario, ativo)
                VALUES
                    (:id_usuario, :nome, :cpf, :email, :telefone, :cargo, :salario, :ativo)";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_usuario", $id_usuario);
        $stmt->bindValue(":nome",       $nome);
        $stmt->bindValue(":cpf",        $cpf);
        $stmt->bindValue(":email",      $email);
        $stmt->bindValue(":telefone",   $telefone);
        $stmt->bindValue(":cargo",      $cargo);
        $stmt->bindValue(":salario",    $salario);
        $stmt->bindValue(":ativo",      $ativo);

        return $stmt->execute();
    }//fim do método cadastrar


    /* LISTAR FUNCIONÁRIOS (com o e-mail de login, se tiver) */
    public function listar(){
        global $conexao;
        $sql = "SELECT f.id_funcionario, f.nome, f.cpf, f.email, f.telefone,
                       f.cargo, f.salario, f.ativo, u.email AS login
                FROM funcionarios f
                LEFT JOIN usuario u ON u.id_usuario = f.id_usuario
                ORDER BY f.nome";

        $stmt = $conexao->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }//fim do método listar


    /* BUSCAR FUNCIONÁRIO PELO ID */
    public function buscarPorId($id_funcionario){
        global $conexao;
        $sql = "SELECT * FROM funcionarios WHERE id_funcionario = :id";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id", $id_funcionario);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }//fim do método buscarPorId


    /* ALTERAR FUNCIONÁRIO */
    public function alterar($id_funcionario, $id_usuario, $nome, $cpf, $email,
                            $telefone, $cargo, $salario, $ativo){
        global $conexao;
        $sql = "UPDATE funcionarios
                SET id_usuario = :id_usuario,
                    nome       = :nome,
                    cpf        = :cpf,
                    email      = :email,
                    telefone   = :telefone,
                    cargo      = :cargo,
                    salario    = :salario,
                    ativo      = :ativo
                WHERE id_funcionario = :id_funcionario";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_funcionario", $id_funcionario);
        $stmt->bindValue(":id_usuario",     $id_usuario);
        $stmt->bindValue(":nome",           $nome);
        $stmt->bindValue(":cpf",            $cpf);
        $stmt->bindValue(":email",          $email);
        $stmt->bindValue(":telefone",       $telefone);
        $stmt->bindValue(":cargo",          $cargo);
        $stmt->bindValue(":salario",        $salario);
        $stmt->bindValue(":ativo",          $ativo);

        return $stmt->execute();
    }//fim do método alterar


    /* EXCLUIR FUNCIONÁRIO */
    public function excluir($id_funcionario){
        global $conexao;
        $sql = "DELETE FROM funcionarios WHERE id_funcionario = :id";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id", $id_funcionario);

        return $stmt->execute();
    }//fim do método excluir


    /* USUÁRIOS QUE PODEM SER LIGADOS A UM FUNCIONÁRIO
       (perfis que não são CLIENTE e que ainda não têm funcionário).
       $id_atual: no alterar, mantém na lista o login que já está ligado. */
    public function listarUsuariosDisponiveis($id_atual = null){
        global $conexao;
        $sql = "SELECT u.id_usuario, u.nome, u.email, u.perfil
                FROM usuario u
                LEFT JOIN funcionarios f ON f.id_usuario = u.id_usuario
                WHERE u.perfil <> 'CLIENTE'
                  AND (f.id_funcionario IS NULL OR u.id_usuario = :id_atual)
                ORDER BY u.nome";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_atual", $id_atual);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }//fim do método listarUsuariosDisponiveis

}//fim da classe
