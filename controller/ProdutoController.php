<?php
// ProdutoController.php
session_start();
require_once '../model/Produto.php';

$produto = new Produto();

// campo vazio vira NULL no banco
function valorOuNulo($campo){
    $valor = trim($_POST[$campo] ?? "");
    return $valor === "" ? null : $valor;
}

//--------------------------------------
/* Cadastrar produto */
if (isset($_POST["acao"]) && $_POST["acao"] == "cadastrar") {

    $id_categoria = (int)($_POST["id_categoria"] ?? 0);
    $nome         = trim($_POST["nome"] ?? "");
    $descricao    = valorOuNulo("descricao");
    $preco        = str_replace(",", ".", $_POST["preco"] ?? "0"); // aceita 10,50
    $estoque      = (int)($_POST["estoque"] ?? 0);
    $imagem       = valorOuNulo("imagem");
    $ativo        = $_POST["ativo"] ?? 1;

    if ($nome == "" || $id_categoria <= 0) {
        echo "<script>alert('Informe o nome e a categoria do produto.'); history.back();</script>";
        exit;
    }

    try {
        $produto->cadastrar($id_categoria, $nome, $descricao, $preco,
                            $estoque, $imagem, $ativo);
        echo "<script>
            alert('Produto cadastrado com sucesso!');
            window.location.href = '../view/produtos/listar.php';
            </script>";
    } catch (PDOException $e) {
        echo "<script>
            alert(" . json_encode("Erro ao cadastrar produto: " . $e->getMessage()) . ");
            history.back();
            </script>";
    }
    exit;
}

//--------------------------------------
/* Alterar produto */
if (isset($_POST["acao"]) && $_POST["acao"] == "alterar") {

    $id_produto   = (int)$_POST["id_produto"];
    $id_categoria = (int)($_POST["id_categoria"] ?? 0);
    $nome         = trim($_POST["nome"] ?? "");
    $descricao    = valorOuNulo("descricao");
    $preco        = str_replace(",", ".", $_POST["preco"] ?? "0");
    $estoque      = (int)($_POST["estoque"] ?? 0);
    $imagem       = valorOuNulo("imagem");
    $ativo        = $_POST["ativo"] ?? 1;

    try {
        $produto->alterar($id_produto, $id_categoria, $nome, $descricao,
                          $preco, $estoque, $imagem, $ativo);
        echo "<script>
            alert('Produto alterado com sucesso!');
            window.location.href = '../view/produtos/listar.php';
            </script>";
    } catch (PDOException $e) {
        echo "<script>
            alert(" . json_encode("Erro ao alterar produto: " . $e->getMessage()) . ");
            history.back();
            </script>";
    }
    exit;
}

echo "Ação inválida.";
?>
