<?php
// listar.php - lista de categorias
session_start();

// Opcional: liberar só para quem está logado (igual ao painel.php)
/*
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../usuarios/login.php");
    exit;
}
*/

require_once __DIR__ . "/../../model/Categoria.php";

$categoria  = new Categoria();
$categorias = $categoria->listar();
$mensagem   = $_GET["mensagem"] ?? "";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorias - Painel</title>
    <link rel="stylesheet" href="../../css/painel.css">
</head>
<body>

    <?php include __DIR__ . "/../includes/menu.php"; ?>

    <div class="main-content">
        <header>
            <h1>Categorias</h1>
            <div class="user-info">
                Bem-vindo, <span><?php echo $_SESSION["nome"] ?? "Visitante"; ?></span>
                <span><?php echo $_SESSION["perfil"] ?? ""; ?></span>
            </div>
        </header>

        <div class="dashboard-container">

            <?php if ($mensagem == "excluido") { ?>
                <div class="mensagem">Categoria excluída com sucesso.</div>
            <?php } elseif ($mensagem == "em_uso") { ?>
                <div class="mensagem mensagem-erro">Não é possível excluir: ainda existem produtos nesta categoria.</div>
            <?php } ?>

            <a href="cadastrar.php" class="btn-cadastrar">Cadastrar categoria</a>

            <div class="table-section">
                <h2>Categorias cadastradas</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Produtos</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($categorias) > 0) { ?>
                        <?php foreach ($categorias as $c) { ?>
                        <tr>
                            <td><?php echo $c["id_categoria"]; ?></td>
                            <td><?php echo htmlspecialchars($c["nome"]); ?></td>
                            <td><?php echo $c["total_produtos"]; ?></td>
                            <td>
                                <a href="alterar.php?id=<?php echo $c['id_categoria']; ?>"
                                   class="btn-alterar">Alterar</a>
                            </td>
                            <td>
                                <form action="excluir.php" method="POST"
                                      onsubmit="return confirm('Deseja excluir esta categoria?');">
                                    <input type="hidden" name="acao" value="excluir">
                                    <input type="hidden" name="id_categoria"
                                           value="<?php echo $c['id_categoria']; ?>">
                                    <button type="submit" class="btn-excluir">Excluir</button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5">Nenhuma categoria cadastrada.</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
