<?php
// excluir.php - excluir funcionário (recebe o POST do botão Excluir da lista)
require_once __DIR__ . '/../../model/Funcionario.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["acao"]) && $_POST["acao"] == "excluir") {

        $id_funcionario = filter_input(INPUT_POST, "id_funcionario", FILTER_VALIDATE_INT);

        if ($id_funcionario && $id_funcionario > 0) {
            $funcionario = new Funcionario();

            if ($funcionario->excluir($id_funcionario)) {
                header("Location: listar.php?mensagem=excluido");
                exit;
            } else {
                echo "Erro ao excluir funcionário.";
            }
        } else {
            echo "ID de funcionário inválido.";
        }
    }
}//fim
