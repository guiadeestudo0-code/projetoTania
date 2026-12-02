<?php
// alterar.php - alterar produto
require_once __DIR__ . "/../../model/Produto.php";
require_once __DIR__ . "/../../model/Categoria.php";

if (!isset($_GET["id"])) {
    exit("ID não informado.");
}
$id = (int)$_GET["id"];

$produto = new Produto();
$dados = $produto->buscarPorId($id);

if (!$dados) {
    exit("Produto não encontrado.");
}

$categoria  = new Categoria();
$categorias = $categoria->listar();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Alterar Produto</title>
    <link rel="stylesheet" href="../../css/formulario.css">
</head>
<body>
    <h2>Alterar Produto</h2>

    <form action="../../controller/ProdutoController.php" method="POST">
        <input type="hidden" name="acao" value="alterar">
        <input type="hidden" name="id_produto" value="<?php echo $dados['id_produto']; ?>">

        <label>Nome:</label>
        <input type="text" name="nome" maxlength="100" required
               value="<?php echo htmlspecialchars($dados['nome']); ?>">

        <label>Categoria:</label>
        <select name="id_categoria" required>
            <?php foreach ($categorias as $c) { ?>
                <option value="<?php echo $c['id_categoria']; ?>"
                    <?php echo $c['id_categoria'] == $dados['id_categoria'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($c['nome']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Descrição:</label>
        <textarea name="descricao"><?php echo htmlspecialchars($dados['descricao'] ?? ''); ?></textarea>

        <div class="linha">
            <div>
                <label>Preço (R$):</label>
                <input type="number" name="preco" step="0.01" min="0" required
                       value="<?php echo $dados['preco']; ?>">
            </div>
            <div>
                <label>Estoque:</label>
                <input type="number" name="estoque" min="0" required
                       value="<?php echo $dados['estoque']; ?>">
            </div>
        </div>

        <label>Imagem (nome do arquivo):</label>
        <input type="text" name="imagem"
               value="<?php echo htmlspecialchars($dados['imagem'] ?? ''); ?>">
        <p class="dica">O arquivo deve estar na pasta <b>imagem/</b> do projeto.</p>

        <label>Status:</label>
        <select name="ativo">
            <option value="1" <?php echo $dados['ativo'] == 1 ? 'selected' : ''; ?>>Ativo (aparece na loja)</option>
            <option value="0" <?php echo $dados['ativo'] == 0 ? 'selected' : ''; ?>>Inativo (não aparece na loja)</option>
        </select>

        <button type="submit">Salvar Alteração</button>
        <a href="listar.php" class="btn-cancelar">Cancelar</a>
    </form>
</body>
</html>
