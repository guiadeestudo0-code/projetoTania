<?php
// listar.php - lista de produtos
session_start();

// Opcional: liberar só para quem está logado (igual ao painel.php)
/*
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../usuarios/login.php");
    exit;
}
*/

require_once __DIR__ . "/../../model/Produto.php";

$produto  = new Produto();
$produtos = $produto->listar();
$mensagem = $_GET["mensagem"] ?? "";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos - Painel</title>
    <link rel="stylesheet" href="../../css/painel.css">
</head>
<body>

    <?php include __DIR__ . "/../includes/menu.php"; ?>

    <div class="main-content">
        <header>
            <h1>Produtos</h1>
            <div class="user-info">
                Bem-vindo, <span><?php echo $_SESSION["nome"] ?? "Visitante"; ?></span>
                <span><?php echo $_SESSION["perfil"] ?? ""; ?></span>
            </div>
        </header>

        <div class="dashboard-container">

            <?php if ($mensagem == "excluido") { ?>
                <div class="mensagem">Produto excluído com sucesso.</div>
            <?php } elseif ($mensagem == "em_uso") { ?>
                <div class="mensagem mensagem-erro">Não é possível excluir: o produto já está em algum carrinho.
                     Em vez de excluir, altere o produto e marque como Inativo.</div>
            <?php } ?>

            <a href="cadastrar.php" class="btn-cadastrar">Cadastrar produto</a>

            <div class="table-section">
                <h2>Produtos cadastrados</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th class="direita">Preço</th>
                            <th class="direita">Estoque</th>
                            <th>Status</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($produtos) > 0) { ?>
                        <?php foreach ($produtos as $p) { ?>
                        <tr>
                            <td><?php echo $p["id_produto"]; ?></td>
                            <td><?php echo htmlspecialchars($p["nome"]); ?></td>
                            <td><?php echo htmlspecialchars($p["categoria"]); ?></td>
                            <td class="direita">R$ <?php echo number_format($p["preco"], 2, ",", "."); ?></td>
                            <td class="direita"><?php echo $p["estoque"]; ?></td>
                            <td>
                                <?php if ($p["ativo"] == 1) { ?>
                                    <span class="badge-ativo">Ativo</span>
                                <?php } else { ?>
                                    <span class="badge-inativo">Inativo</span>
                                <?php } ?>
                            </td>
                            <td>
                                <a href="alterar.php?id=<?php echo $p['id_produto']; ?>"
                                   class="btn-alterar">Alterar</a>
                            </td>
                            <td>
                                <form action="excluir.php" method="POST"
                                      onsubmit="return confirm('Deseja excluir este produto?');">
                                    <input type="hidden" name="acao" value="excluir">
                                    <input type="hidden" name="id_produto"
                                           value="<?php echo $p['id_produto']; ?>">
                                    <button type="submit" class="btn-excluir">Excluir</button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="8">Nenhum produto cadastrado.</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
