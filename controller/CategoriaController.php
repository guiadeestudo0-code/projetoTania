<?php
// CategoriaController.php
session_start();
require_once '../model/Categoria.php';

$categoria = new Categoria();

//--------------------------------------
/* Cadastrar categoria */
if (isset($_POST["acao"]) && $_POST["acao"] == "cadastrar") {

    $nome = trim($_POST["nome"] ?? "");

    if ($nome == "") {
        echo "<script>alert('Informe o nome da categoria.'); history.back();</script>";
        exit;
    }

    try {
        $categoria->cadastrar($nome);
        echo "<script>
            alert('Categoria cadastrada com sucesso!');
            window.location.href = '../view/categorias/listar.php';
            </script>";
    } catch (PDOException $e) {
        echo "<script>
            alert('Erro ao cadastrar: já existe uma categoria com esse nome?');
            history.back();
            </script>";
    }
    exit;
}

//--------------------------------------
/* Alterar categoria */
if (isset($_POST["acao"]) && $_POST["acao"] == "alterar") {

    $id_categoria = (int)$_POST["id_categoria"];
    $nome         = trim($_POST["nome"] ?? "");

    try {
        $categoria->alterar($id_categoria, $nome);
        echo "<script>
            alert('Categoria alterada com sucesso!');
            window.location.href = '../view/categorias/listar.php';
            </script>";
    } catch (PDOException $e) {
        echo "<script>
            alert('Erro ao alterar: já existe uma categoria com esse nome?');
            history.back();
            </script>";
    }
    exit;
}

echo "Ação inválida.";
?>
