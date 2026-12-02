<?php
// FuncionarioController.php
session_start();
require_once '../model/Funcionario.php';

$funcionario = new Funcionario();

// campo vazio vira NULL no banco
function valorOuNulo($campo){
    $valor = trim($_POST[$campo] ?? "");
    return $valor === "" ? null : $valor;
}

//--------------------------------------
/* Cadastrar funcionário */
if (isset($_POST["acao"]) && $_POST["acao"] == "cadastrar") {

    $id_usuario = valorOuNulo("id_usuario");
    $nome       = trim($_POST["nome"] ?? "");
    $cpf        = valorOuNulo("cpf");
    $email      = valorOuNulo("email");
    $telefone   = valorOuNulo("telefone");
    $cargo      = valorOuNulo("cargo");
    $salario    = valorOuNulo("salario");
    $ativo      = $_POST["ativo"] ?? 1;

    if ($nome == "") {
        echo "<script>alert('Informe o nome do funcionário.'); history.back();</script>";
        exit;
    }

    try {
        $funcionario->cadastrar($id_usuario, $nome, $cpf, $email,
                                $telefone, $cargo, $salario, $ativo);
        echo "<script>
            alert('Funcionário cadastrado com sucesso!');
            window.location.href = '../view/funcionarios/listar.php';
            </script>";
    } catch (PDOException $e) {
        echo "<script>
            alert(" . json_encode("Erro ao cadastrar funcionário: " . $e->getMessage()) . ");
            history.back();
            </script>";
    }
    exit;
}

//--------------------------------------
/* Alterar funcionário */
if (isset($_POST["acao"]) && $_POST["acao"] == "alterar") {

    $id_funcionario = (int)$_POST["id_funcionario"];
    $id_usuario     = valorOuNulo("id_usuario");
    $nome           = trim($_POST["nome"] ?? "");
    $cpf            = valorOuNulo("cpf");
    $email          = valorOuNulo("email");
    $telefone       = valorOuNulo("telefone");
    $cargo          = valorOuNulo("cargo");
    $salario        = valorOuNulo("salario");
    $ativo          = $_POST["ativo"] ?? 1;

    try {
        $funcionario->alterar($id_funcionario, $id_usuario, $nome, $cpf, $email,
                              $telefone, $cargo, $salario, $ativo);
        echo "<script>
            alert('Funcionário alterado com sucesso!');
            window.location.href = '../view/funcionarios/listar.php';
            </script>";
    } catch (PDOException $e) {
        echo "<script>
            alert(" . json_encode("Erro ao alterar funcionário: " . $e->getMessage()) . ");
            history.back();
            </script>";
    }
    exit;
}

echo "Ação inválida.";
?>
