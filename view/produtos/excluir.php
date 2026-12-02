<?php
// excluir.php - excluir produto (recebe o POST do botão Excluir da lista)
require_once __DIR__ . '/../../model/Produto.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["acao"]) && $_POST["acao"] == "excluir") {

        $id_produto = filter_input(INPUT_POST, "id_produto", FILTER_VALIDATE_INT);

        if ($id_produto && $id_produto > 0) {
            $produto = new Produto();

            try {
                $produto->excluir($id_produto);
                header("Location: listar.php?mensagem=excluido");
            } catch (PDOException $e) {
                // chave estrangeira: o produto está em algum carrinho
                header("Location: listar.php?mensagem=em_uso");
            }
            exit;
        } else {
            echo "ID de produto inválido.";
        }
    }
}//fim
