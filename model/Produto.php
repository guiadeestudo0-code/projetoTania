<?php
// Produto.php
require_once __DIR__."/../conexao/conexao.php";

class Produto{

    /* CADASTRAR PRODUTO */
    public function cadastrar($id_categoria, $nome, $descricao, $preco,
                              $estoque, $imagem, $ativo){
        global $conexao;
        $sql = "INSERT INTO produto
                    (id_categoria, nome, descricao, preco, estoque, imagem, ativo)
                VALUES
                    (:id_categoria, :nome, :descricao, :preco, :estoque, :imagem, :ativo)";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_categoria", $id_categoria);
        $stmt->bindValue(":nome",         $nome);
        $stmt->bindValue(":descricao",    $descricao);
        $stmt->bindValue(":preco",        $preco);
        $stmt->bindValue(":estoque",      $estoque);
        $stmt->bindValue(":imagem",       $imagem);
        $stmt->bindValue(":ativo",        $ativo);

        return $stmt->execute();
    }//fim do método cadastrar


    /* LISTAR TODOS OS PRODUTOS (painel), com o nome da categoria */
    public function listar(){
        global $conexao;
        $sql = "SELECT p.id_produto, p.nome, p.preco, p.estoque, p.ativo,
                       c.nome AS categoria
                FROM produto p
                JOIN categoria c ON c.id_categoria = p.id_categoria
                ORDER BY p.nome";

        $stmt = $conexao->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }//fim do método listar


    /* LISTAR PRODUTOS PARA A LOJA (só ativos; filtro opcional por categoria) */
    public function listarAtivos($id_categoria = null){
        global $conexao;
        $sql = "SELECT p.id_produto, p.nome, p.descricao, p.preco, p.estoque,
                       p.imagem, c.nome AS categoria
                FROM produto p
                JOIN categoria c ON c.id_categoria = p.id_categoria
                WHERE p.ativo = 1";

        if ($id_categoria) {
            $sql .= " AND p.id_categoria = :id_categoria";
        }
        $sql .= " ORDER BY p.nome";

        $stmt = $conexao->prepare($sql);
        if ($id_categoria) {
            $stmt->bindValue(":id_categoria", $id_categoria);
        }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }//fim do método listarAtivos


    /* BUSCAR PRODUTO PELO ID */
    public function buscarPorId($id_produto){
        global $conexao;
        $sql = "SELECT * FROM produto WHERE id_produto = :id";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id", $id_produto);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }//fim do método buscarPorId


    /* ALTERAR PRODUTO */
    public function alterar($id_produto, $id_categoria, $nome, $descricao,
                            $preco, $estoque, $imagem, $ativo){
        global $conexao;
        $sql = "UPDATE produto
                SET id_categoria = :id_categoria,
                    nome         = :nome,
                    descricao    = :descricao,
                    preco        = :preco,
                    estoque      = :estoque,
                    imagem       = :imagem,
                    ativo        = :ativo
                WHERE id_produto = :id_produto";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_produto",   $id_produto);
        $stmt->bindValue(":id_categoria", $id_categoria);
        $stmt->bindValue(":nome",         $nome);
        $stmt->bindValue(":descricao",    $descricao);
        $stmt->bindValue(":preco",        $preco);
        $stmt->bindValue(":estoque",      $estoque);
        $stmt->bindValue(":imagem",       $imagem);
        $stmt->bindValue(":ativo",        $ativo);

        return $stmt->execute();
    }//fim do método alterar


    /* EXCLUIR PRODUTO
       (o banco não deixa excluir se o produto estiver em algum carrinho;
        nesse caso, marque o produto como inativo) */
    public function excluir($id_produto){
        global $conexao;
        $sql = "DELETE FROM produto WHERE id_produto = :id";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id", $id_produto);

        return $stmt->execute();
    }//fim do método excluir

}//fim da classe
