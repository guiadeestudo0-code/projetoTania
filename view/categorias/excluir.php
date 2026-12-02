<?php
// excluir.php - excluir categoria (recebe o POST do botão Excluir da lista)
require_once __DIR__ . '/../../model/Categoria.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["acao"]) && $_POST["acao"] == "excluir") {

        $id_categoria = filter_input(INPUT_POST, "id_categoria", FILTER_VALIDATE_INT);

        if ($id_categoria && $id_categoria > 0) {
            $categoria = new Categoria();

            try {
                $categoria->excluir($id_categoria);
                header("Location: listar.php?mensagem=excluido");
            } catch (PDOException $e) {
                // chave estrangeira: ainda há produtos nesta categoria
                header("Location: listar.php?mensagem=em_uso");
            }
            exit;
        } else {
            echo "ID de categoria inválido.";
        }
    }
}//fim
