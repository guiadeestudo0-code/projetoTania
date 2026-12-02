<?php
// cadastrar.php - cadastro de categoria
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Categoria</title>
    <link rel="stylesheet" href="../../css/formulario.css">
</head>
<body>
    <h2>Cadastro de Categoria</h2>

    <form action="../../controller/CategoriaController.php" method="POST">
        <input type="hidden" name="acao" value="cadastrar">

        <label>Nome da categoria:</label>
        <input type="text" name="nome" maxlength="60" required>

        <button type="submit">Cadastrar</button>
        <a href="listar.php" class="btn-cancelar">Voltar</a>
    </form>
</body>
</html>
