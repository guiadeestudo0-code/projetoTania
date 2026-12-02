<?php
// Categoria.php
require_once __DIR__."/../conexao/conexao.php";

class Categoria{

    /* CADASTRAR CATEGORIA */
    public function cadastrar($nome){
        global $conexao;
        $sql = "INSERT INTO categoria (nome) VALUES (:nome)";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":nome", $nome);

        return $stmt->execute();
    }//fim do método cadastrar


    /* LISTAR CATEGORIAS (com a quantidade de produtos de cada uma) */
    public function listar(){
        global $conexao;
        $sql = "SELECT c.id_categoria, c.nome, COUNT(p.id_produto) AS total_produtos
                FROM categoria c
                LEFT JOIN produto p ON p.id_categoria = c.id_categoria
                GROUP BY c.id_categoria, c.nome
                ORDER BY c.nome";

        $stmt = $conexao->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }//fim do método listar


    /* BUSCAR CATEGORIA PELO ID */
    public function buscarPorId($id_categoria){
        global $conexao;
        $sql = "SELECT * FROM categoria WHERE id_categoria = :id";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id", $id_categoria);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }//fim do método buscarPorId


    /* ALTERAR CATEGORIA */
    public function alterar($id_categoria, $nome){
        global $conexao;
        $sql = "UPDATE categoria SET nome = :nome WHERE id_categoria = :id";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id",   $id_categoria);
        $stmt->bindValue(":nome", $nome);

        return $stmt->execute();
    }//fim do método alterar


    /* EXCLUIR CATEGORIA
       (o banco não deixa excluir se ainda houver produtos nela) */
    public function excluir($id_categoria){
        global $conexao;
        $sql = "DELETE FROM categoria WHERE id_categoria = :id";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id", $id_categoria);

        return $stmt->execute();
    }//fim do método excluir

}//fim da classe
