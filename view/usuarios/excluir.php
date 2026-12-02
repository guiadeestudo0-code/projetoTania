<!-- excluir.php -->
 <?php

 require_once __DIR__ . '/../../model/Usuario.php';

 if($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["acao"])
        && $_POST["acao"]=="excluir") {
    
        $id_usuario = filter_input(
            INPUT_POST,
            "id_usuario",
            FILTER_VALIDATE_INT
        );
        if ($id_usuario && $id_usuario > 0) {
            $usuario = new Usuario();

            if($usuario->excluir($id_usuario)) {
                header("Location: ../painel.php?mensagem=excluido");
                exit;
            } else {
                echo "Erro ao excluir  usuário.";
            }
        } else {
            echo "ID de usuário inválido.";
        }
    }    
 }//fim