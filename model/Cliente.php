<?php
// Cliente.php
require_once __DIR__."/../conexao/conexao.php";

class Cliente{

    /* CADASTRAR CLIENTE (o login já existe na tabela usuario) */
    public function cadastrar($id_usuario, $cpf, $telefone, $endereco,
                              $cidade, $uf, $cep){
        global $conexao;
        $sql = "INSERT INTO cliente
                    (id_usuario, cpf, telefone, endereco, cidade, uf, cep)
                VALUES
                    (:id_usuario, :cpf, :telefone, :endereco, :cidade, :uf, :cep)";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_usuario", $id_usuario);
        $stmt->bindValue(":cpf",        $cpf);
        $stmt->bindValue(":telefone",   $telefone);
        $stmt->bindValue(":endereco",   $endereco);
        $stmt->bindValue(":cidade",     $cidade);
        $stmt->bindValue(":uf",         $uf);
        $stmt->bindValue(":cep",        $cep);

        return $stmt->execute();
    }//fim do método cadastrar


    /* LISTAR CLIENTES (nome e e-mail vêm da tabela usuario) */
    public function listar(){
        global $conexao;
        $sql = "SELECT c.id_cliente, u.nome, u.email, c.cpf, c.telefone,
                       c.cidade, c.uf, u.ativo
                FROM cliente c
                JOIN usuario u ON u.id_usuario = c.id_usuario
                ORDER BY u.nome";

        $stmt = $conexao->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }//fim do método listar


    /* BUSCAR CLIENTE PELO ID */
    public function buscarPorId($id_cliente){
        global $conexao;
        $sql = "SELECT c.*, u.nome, u.email
                FROM cliente c
                JOIN usuario u ON u.id_usuario = c.id_usuario
                WHERE c.id_cliente = :id";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id", $id_cliente);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }//fim do método buscarPorId


    /* BUSCAR CLIENTE PELO LOGIN (id_usuario da sessão) */
    public function buscarPorUsuario($id_usuario){
        global $conexao;
        $sql = "SELECT * FROM cliente WHERE id_usuario = :id_usuario";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_usuario", $id_usuario);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }//fim do método buscarPorUsuario


    /* DEVOLVE O id_cliente DE UM LOGIN.
       Se o usuário (perfil CLIENTE) ainda não tem cadastro de cliente,
       cria um só com o vínculo; os outros dados podem ser preenchidos depois. */
    public function obterIdCliente($id_usuario){
        global $conexao;

        $cliente = $this->buscarPorUsuario($id_usuario);
        if ($cliente) {
            return $cliente["id_cliente"];
        }

        $this->cadastrar($id_usuario, null, null, null, null, null, null);
        return $conexao->lastInsertId();
    }//fim do método obterIdCliente


    /* ALTERAR CLIENTE */
    public function alterar($id_cliente, $cpf, $telefone, $endereco,
                            $cidade, $uf, $cep){
        global $conexao;
        $sql = "UPDATE cliente
                SET cpf      = :cpf,
                    telefone = :telefone,
                    endereco = :endereco,
                    cidade   = :cidade,
                    uf       = :uf,
                    cep      = :cep
                WHERE id_cliente = :id_cliente";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_cliente", $id_cliente);
        $stmt->bindValue(":cpf",        $cpf);
        $stmt->bindValue(":telefone",   $telefone);
        $stmt->bindValue(":endereco",   $endereco);
        $stmt->bindValue(":cidade",     $cidade);
        $stmt->bindValue(":uf",         $uf);
        $stmt->bindValue(":cep",        $cep);

        return $stmt->execute();
    }//fim do método alterar


    /* EXCLUIR CLIENTE (apaga junto os carrinhos dele - ON DELETE CASCADE;
       o login em usuario continua existindo) */
    public function excluir($id_cliente){
        global $conexao;
        $sql = "DELETE FROM cliente WHERE id_cliente = :id";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id", $id_cliente);

        return $stmt->execute();
    }//fim do método excluir


    /* USUÁRIOS COM PERFIL CLIENTE QUE AINDA NÃO TÊM CADASTRO DE CLIENTE */
    public function listarUsuariosSemCliente(){
        global $conexao;
        $sql = "SELECT u.id_usuario, u.nome, u.email
                FROM usuario u
                LEFT JOIN cliente c ON c.id_usuario = u.id_usuario
                WHERE u.perfil = 'CLIENTE' AND c.id_cliente IS NULL
                ORDER BY u.nome";

        $stmt = $conexao->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }//fim do método listarUsuariosSemCliente

}//fim da classe
