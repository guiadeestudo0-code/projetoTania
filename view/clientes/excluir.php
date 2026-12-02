<?php
// excluir.php - excluir cliente (recebe o POST do botão Excluir da lista)
require_once __DIR__ . '/../../model/Cliente.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["acao"]) && $_POST["acao"] == "excluir") {

        $id_cliente = filter_input(INPUT_POST, "id_cliente", FILTER_VALIDATE_INT);

        if ($id_cliente && $id_cliente > 0) {
            $cliente = new Cliente();

            if ($cliente->excluir($id_cliente)) {
                header("Location: listar.php?mensagem=excluido");
                exit;
            } else {
                echo "Erro ao excluir cliente.";
            }
        } else {
            echo "ID de cliente inválido.";
        }
    }
}//fim
