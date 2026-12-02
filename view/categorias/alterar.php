<?php
// alterar.php - alterar categoria
require_once __DIR__ . "/../../model/Categoria.php";

if (!isset($_GET["id"])) {
    exit("ID não informado.");
}
$id = (int)$_GET["id"];

$categoria = new Categoria();
$dados = $categoria->buscarPorId($id);

if (!$dados) {
    exit("Categoria não encontrada.");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Alterar Categoria</title>
    <link rel="stylesheet" href="../../css/formulario.css">
</head>
<body>
    <h2>Alterar Categoria</h2>

    <form action="../../controller/CategoriaController.php" method="POST">
        <input type="hidden" name="acao" value="alterar">
        <input type="hidden" name="id_categoria" value="<?php echo $dados['id_categoria']; ?>">

        <label>Nome da categoria:</label>
        <input type="text" name="nome" maxlength="60" required
               value="<?php echo htmlspecialchars($dados['nome']); ?>">

        <button type="submit">Salvar Alteração</button>
        <a href="listar.php" class="btn-cancelar">Cancelar</a>
    </form>
</body>
</html>
