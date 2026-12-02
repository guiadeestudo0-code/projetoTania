<?php
// cadastrar.php - cadastro de produto
require_once __DIR__ . "/../../model/Categoria.php";

// categorias para o campo de seleção
$categoria  = new Categoria();
$categorias = $categoria->listar();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Produto</title>
    <link rel="stylesheet" href="../../css/formulario.css">
</head>
<body>
    <h2>Cadastro de Produto</h2>

    <form action="../../controller/ProdutoController.php" method="POST">
        <input type="hidden" name="acao" value="cadastrar">

        <label>Nome:</label>
        <input type="text" name="nome" maxlength="100" required>

        <label>Categoria:</label>
        <select name="id_categoria" required>
            <option value="">Selecione...</option>
            <?php foreach ($categorias as $c) { ?>
                <option value="<?php echo $c['id_categoria']; ?>">
                    <?php echo htmlspecialchars($c['nome']); ?>
                </option>
            <?php } ?>
        </select>
        <?php if (count($categorias) == 0) { ?>
            <p class="dica">Nenhuma categoria cadastrada.
               <a href="../categorias/cadastrar.php">Cadastre uma categoria</a> primeiro.</p>
        <?php } ?>

        <label>Descrição:</label>
        <textarea name="descricao"></textarea>

        <div class="linha">
            <div>
                <label>Preço (R$):</label>
                <input type="number" name="preco" step="0.01" min="0" required>
            </div>
            <div>
                <label>Estoque:</label>
                <input type="number" name="estoque" min="0" value="0" required>
            </div>
        </div>

        <label>Imagem (nome do arquivo):</label>
        <input type="text" name="imagem" placeholder="ex.: produto1.jpg">
        <p class="dica">Coloque o arquivo na pasta <b>imagem/</b> do projeto e escreva o nome aqui.</p>

        <label>Status:</label>
        <select name="ativo">
            <option value="1">Ativo (aparece na loja)</option>
            <option value="0">Inativo (não aparece na loja)</option>
        </select>

        <button type="submit">Cadastrar</button>
        <a href="listar.php" class="btn-cancelar">Voltar</a>
    </form>
</body>
</html>
