<?php
session_start();
require_once '../model/Usuario.php';

$usuario = new Usuario();

//--------------------------------------
/*Alterar usuario*/
if(isset($_POST["acao"]) && $_POST["acao"] == "alterar"){

    $id_usuario =$_POST["id_usuario"];
    $nome =$_POST["nome"];
    $email =$_POST["email"];
    $perfil =$_POST["perfil"];
    $ativo =$_POST["ativo"];

    $resultado = $usuario->alterar(
        $id_usuario,
        $nome,
        $email,
        $perfil,
        $ativo);

if($resultado) {
    echo "<script>
    alert('Usuario alterado com sucesso');
    window.location.href = '../view/painel.php';
    </script>";
}else{
    echo "<script>
    alert('Erro ao alterar usuario.');
    history.back();
    </script>";
}
exit;
}
//-------------------------------------------------------

if (isset($_POST["nome"])) {
    if (
        isset($_POST["email"]) &&
        isset($_POST["senha"]) &&
        isset($_POST["perfil"]) &&
        isset($_POST["ativo"])
    ) {
        $nome  = $_POST["nome"];
        $email = $_POST["email"];
        $senha = $_POST["senha"];
        $perfil = $_POST["perfil"];
        $ativo  = $_POST["ativo"];

        $resultado = $usuario->cadastrar(
            $nome,$email, $senha,$perfil,$ativo);

        if ($resultado) {
            echo "<script>
                alert('Usuário cadastrado com sucesso!');
                window.location.href = '../view/usuarios/login.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Erro ao cadastrar o usuário.');
                    history.back();
                  </script>";
        }
        exit;
    } else {
        echo "Preencha todos os campos.";
        exit;
    }
}

/*Fazer Login*/
if(isset($_POST["acao"]) && $_POST["acao"]=="login") {

    $email = $_POST["email"] ?? "";
    $senha = $_POST["senha"] ?? "";

    $dadosUsuario=
    $usuario->buscarPorEmail($email,$senha);

    if($dadosUsuario) {
        session_regenerate_id(true);
        $_SESSION["id_usuario"]= $dadosUsuario["id_usuario"];
        $_SESSION["nome"]      = $dadosUsuario["nome"];
        $_SESSION["email"]     = $dadosUsuario["email"];
        $_SESSION["perfil"]    = $dadosUsuario["perfil"];

        echo "<script>
                window.location.href = '../view/painel.php';
              </script>";
        exit;
    } else {
        echo "<script>
            alert('E-mail ou senha inválidos, ou usuário inativo.');
            history.back();
            </script>";
        exit;
    }
}
echo "Ação inválida.";
?>


