<?php
// ClienteController.php
session_start();
require_once '../model/Cliente.php';

$cliente = new Cliente();

// campo vazio vira NULL no banco (importante para o CPF, que é único)
function valorOuNulo($campo){
    $valor = trim($_POST[$campo] ?? "");
    return $valor === "" ? null : $valor;
}

//--------------------------------------
/* Cadastrar cliente */
if (isset($_POST["acao"]) && $_POST["acao"] == "cadastrar") {

    $id_usuario = (int)($_POST["id_usuario"] ?? 0);
    $cpf        = valorOuNulo("cpf");
    $telefone   = valorOuNulo("telefone");
    $endereco   = valorOuNulo("endereco");
    $cidade     = valorOuNulo("cidade");
    $uf         = valorOuNulo("uf");
    $cep        = valorOuNulo("cep");

    if ($id_usuario <= 0) {
        echo "<script>alert('Escolha o usuário (login) do cliente.'); history.back();</script>";
        exit;
    }

    try {
        $cliente->cadastrar($id_usuario, $cpf, $telefone, $endereco,
                            $cidade, $uf, $cep);
        echo "<script>
            alert('Cliente cadastrado com sucesso!');
            window.location.href = '../view/clientes/listar.php';
            </script>";
    } catch (PDOException $e) {
        echo "<script>
            alert(" . json_encode("Erro ao cadastrar cliente (CPF ou usuário já cadastrado?): " . $e->getMessage()) . ");
            history.back();
            </script>";
    }
    exit;
}

//--------------------------------------
/* Alterar cliente */
if (isset($_POST["acao"]) && $_POST["acao"] == "alterar") {

    $id_cliente = (int)$_POST["id_cliente"];
    $cpf        = valorOuNulo("cpf");
    $telefone   = valorOuNulo("telefone");
    $endereco   = valorOuNulo("endereco");
    $cidade     = valorOuNulo("cidade");
    $uf         = valorOuNulo("uf");
    $cep        = valorOuNulo("cep");

    try {
        $cliente->alterar($id_cliente, $cpf, $telefone, $endereco,
                          $cidade, $uf, $cep);
        echo "<script>
            alert('Cliente alterado com sucesso!');
            window.location.href = '../view/clientes/listar.php';
            </script>";
    } catch (PDOException $e) {
        echo "<script>
            alert(" . json_encode("Erro ao alterar cliente (CPF já cadastrado?): " . $e->getMessage()) . ");
            history.back();
            </script>";
    }
    exit;
}

echo "Ação inválida.";
?>
