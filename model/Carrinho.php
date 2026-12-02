<?php
// Carrinho.php
require_once __DIR__."/../conexao/conexao.php";

class Carrinho{

    /* BUSCAR O CARRINHO ABERTO DO CLIENTE (ou false se não tiver) */
    public function buscarAberto($id_cliente){
        global $conexao;
        $sql = "SELECT * FROM carrinho
                WHERE id_cliente = :id_cliente AND status = 'ABERTO'
                ORDER BY id_carrinho DESC
                LIMIT 1";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_cliente", $id_cliente);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }//fim do método buscarAberto


    /* CRIAR UM CARRINHO NOVO E DEVOLVER O ID DELE */
    public function criar($id_cliente){
        global $conexao;
        $sql = "INSERT INTO carrinho (id_cliente, status) VALUES (:id_cliente, 'ABERTO')";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_cliente", $id_cliente);
        $stmt->execute();

        return $conexao->lastInsertId();
    }//fim do método criar


    /* PEGAR O ID DO CARRINHO ABERTO; SE NÃO EXISTIR, CRIA UM */
    public function obterIdAberto($id_cliente){
        $carrinho = $this->buscarAberto($id_cliente);
        if ($carrinho) {
            return $carrinho["id_carrinho"];
        }
        return $this->criar($id_cliente);
    }//fim do método obterIdAberto


    /* QUANTIDADE QUE JÁ EXISTE DE UM PRODUTO NO CARRINHO (0 se não tiver) */
    public function quantidadeNoCarrinho($id_carrinho, $id_produto){
        global $conexao;
        $sql = "SELECT quantidade FROM carrinho_item
                WHERE id_carrinho = :id_carrinho AND id_produto = :id_produto";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_carrinho", $id_carrinho);
        $stmt->bindValue(":id_produto",  $id_produto);
        $stmt->execute();

        $item = $stmt->fetch(PDO::FETCH_ASSOC);
        return $item ? (int)$item["quantidade"] : 0;
    }//fim do método quantidadeNoCarrinho


    /* ADICIONAR PRODUTO AO CARRINHO
       Se o produto já estiver no carrinho, soma a quantidade.
       O preço é copiado do produto neste momento (preco_unitario). */
    public function adicionarItem($id_carrinho, $id_produto, $quantidade, $preco){
        global $conexao;

        if ($this->quantidadeNoCarrinho($id_carrinho, $id_produto) > 0) {
            $sql = "UPDATE carrinho_item
                    SET quantidade = quantidade + :quantidade
                    WHERE id_carrinho = :id_carrinho AND id_produto = :id_produto";
            $stmt = $conexao->prepare($sql);
        } else {
            $sql = "INSERT INTO carrinho_item
                        (id_carrinho, id_produto, quantidade, preco_unitario)
                    VALUES
                        (:id_carrinho, :id_produto, :quantidade, :preco)";
            $stmt = $conexao->prepare($sql);
            $stmt->bindValue(":preco", $preco);
        }

        $stmt->bindValue(":id_carrinho", $id_carrinho);
        $stmt->bindValue(":id_produto",  $id_produto);
        $stmt->bindValue(":quantidade",  $quantidade);

        return $stmt->execute();
    }//fim do método adicionarItem


    /* ALTERAR A QUANTIDADE DE UM ITEM (se for 0 ou menos, remove o item) */
    public function alterarQuantidade($id_carrinho, $id_produto, $quantidade){
        global $conexao;

        if ($quantidade <= 0) {
            return $this->removerItem($id_carrinho, $id_produto);
        }

        $sql = "UPDATE carrinho_item
                SET quantidade = :quantidade
                WHERE id_carrinho = :id_carrinho AND id_produto = :id_produto";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":quantidade",  $quantidade);
        $stmt->bindValue(":id_carrinho", $id_carrinho);
        $stmt->bindValue(":id_produto",  $id_produto);

        return $stmt->execute();
    }//fim do método alterarQuantidade


    /* REMOVER UM ITEM DO CARRINHO */
    public function removerItem($id_carrinho, $id_produto){
        global $conexao;
        $sql = "DELETE FROM carrinho_item
                WHERE id_carrinho = :id_carrinho AND id_produto = :id_produto";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_carrinho", $id_carrinho);
        $stmt->bindValue(":id_produto",  $id_produto);

        return $stmt->execute();
    }//fim do método removerItem


    /* ESVAZIAR O CARRINHO (apaga todos os itens) */
    public function esvaziar($id_carrinho){
        global $conexao;
        $sql = "DELETE FROM carrinho_item WHERE id_carrinho = :id_carrinho";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_carrinho", $id_carrinho);

        return $stmt->execute();
    }//fim do método esvaziar


    /* LISTAR OS ITENS DO CARRINHO, COM NOME DO PRODUTO E SUBTOTAL */
    public function listarItens($id_carrinho){
        global $conexao;
        $sql = "SELECT ci.id_produto, p.nome, p.imagem, p.estoque,
                       ci.quantidade, ci.preco_unitario,
                       ci.quantidade * ci.preco_unitario AS subtotal
                FROM carrinho_item ci
                JOIN produto p ON p.id_produto = ci.id_produto
                WHERE ci.id_carrinho = :id_carrinho
                ORDER BY p.nome";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_carrinho", $id_carrinho);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }//fim do método listarItens


    /* TOTAL DO CARRINHO EM R$ */
    public function calcularTotal($id_carrinho){
        global $conexao;
        $sql = "SELECT COALESCE(SUM(quantidade * preco_unitario), 0) AS total
                FROM carrinho_item
                WHERE id_carrinho = :id_carrinho";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_carrinho", $id_carrinho);
        $stmt->execute();

        return (float)$stmt->fetch(PDO::FETCH_ASSOC)["total"];
    }//fim do método calcularTotal


    /* QUANTIDADE DE UNIDADES NO CARRINHO (para mostrar no botão da loja) */
    public function contarUnidades($id_carrinho){
        global $conexao;
        $sql = "SELECT COALESCE(SUM(quantidade), 0) AS total
                FROM carrinho_item
                WHERE id_carrinho = :id_carrinho";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id_carrinho", $id_carrinho);
        $stmt->execute();

        return (int)$stmt->fetch(PDO::FETCH_ASSOC)["total"];
    }//fim do método contarUnidades


    /* FINALIZAR A COMPRA
       Tudo dentro de uma TRANSAÇÃO: ou baixa o estoque de todos os itens
       e fecha o carrinho, ou não faz nada (rollBack).
       Se faltar estoque, lança uma Exception com a mensagem. */
    public function finalizar($id_carrinho){
        global $conexao;

        $itens = $this->listarItens($id_carrinho);
        if (count($itens) == 0) {
            throw new Exception("O carrinho está vazio.");
        }

        $conexao->beginTransaction();
        try {
            // baixa o estoque só se tiver quantidade suficiente
            $sqlEstoque = "UPDATE produto
                           SET estoque = estoque - :qtd
                           WHERE id_produto = :id_produto AND estoque >= :qtd_minima";
            $stmt = $conexao->prepare($sqlEstoque);

            foreach ($itens as $item) {
                $stmt->bindValue(":qtd",        $item["quantidade"]);
                $stmt->bindValue(":qtd_minima", $item["quantidade"]);
                $stmt->bindValue(":id_produto", $item["id_produto"]);
                $stmt->execute();

                // nenhuma linha alterada = estoque insuficiente
                if ($stmt->rowCount() == 0) {
                    throw new Exception("Estoque insuficiente para: " . $item["nome"]);
                }
            }

            $sql = "UPDATE carrinho
                    SET status = 'FINALIZADO', data_finalizacao = CURRENT_TIMESTAMP
                    WHERE id_carrinho = :id_carrinho AND status = 'ABERTO'";
            $stmt = $conexao->prepare($sql);
            $stmt->bindValue(":id_carrinho", $id_carrinho);
            $stmt->execute();

            $conexao->commit();
            return true;

        } catch (Exception $e) {
            $conexao->rollBack();
            throw $e;
        }
    }//fim do método finalizar


    /* LISTAR CARRINHOS COM CLIENTE, QUANTIDADE DE ITENS E TOTAL
       Sem parâmetro: todos (painel). Com $id_cliente: só os daquele cliente. */
    public function listar($id_cliente = null){
        global $conexao;
        $sql = "SELECT c.id_carrinho, c.status, c.data_criacao, c.data_finalizacao,
                       u.nome AS cliente,
                       COUNT(ci.id_item) AS itens,
                       COALESCE(SUM(ci.quantidade * ci.preco_unitario), 0) AS total
                FROM carrinho c
                JOIN cliente cl ON cl.id_cliente = c.id_cliente
                JOIN usuario u  ON u.id_usuario  = cl.id_usuario
                LEFT JOIN carrinho_item ci ON ci.id_carrinho = c.id_carrinho";

        if ($id_cliente) {
            $sql .= " WHERE c.id_cliente = :id_cliente";
        }
        $sql .= " GROUP BY c.id_carrinho, c.status, c.data_criacao, c.data_finalizacao, u.nome
                  ORDER BY c.id_carrinho DESC";

        $stmt = $conexao->prepare($sql);
        if ($id_cliente) {
            $stmt->bindValue(":id_cliente", $id_cliente);
        }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }//fim do método listar


    /* BUSCAR UM CARRINHO PELO ID, COM O NOME DO CLIENTE */
    public function buscarPorId($id_carrinho){
        global $conexao;
        $sql = "SELECT c.*, u.nome AS cliente, u.email
                FROM carrinho c
                JOIN cliente cl ON cl.id_cliente = c.id_cliente
                JOIN usuario u  ON u.id_usuario  = cl.id_usuario
                WHERE c.id_carrinho = :id";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id", $id_carrinho);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }//fim do método buscarPorId


    /* CANCELAR UM CARRINHO ABERTO (usado no painel) */
    public function cancelar($id_carrinho){
        global $conexao;
        $sql = "UPDATE carrinho SET status = 'CANCELADO'
                WHERE id_carrinho = :id AND status = 'ABERTO'";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id", $id_carrinho);

        return $stmt->execute();
    }//fim do método cancelar

}//fim da classe
