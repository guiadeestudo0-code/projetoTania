<?php
// listar.php - lista de clientes
session_start();

// Opcional: liberar só para quem está logado (igual ao painel.php)
/*
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../usuarios/login.php");
    exit;
}
*/

require_once __DIR__ . "/../../model/Cliente.php";

$cliente  = new Cliente();
$clientes = $cliente->listar();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes - Painel</title>
    <link rel="stylesheet" href="../../css/painel.css">
</head>
<body>

    <?php include __DIR__ . "/../includes/menu.php"; ?>

    <div class="main-content">
        <header>
            <h1>Clientes</h1>
            <div class="user-info">
                Bem-vindo, <span><?php echo $_SESSION["nome"] ?? "Visitante"; ?></span>
                <span><?php echo $_SESSION["perfil"] ?? ""; ?></span>
            </div>
        </header>

        <div class="dashboard-container">

            <?php if (($_GET["mensagem"] ?? "") == "excluido") { ?>
                <div class="mensagem">Cliente excluído com sucesso.</div>
            <?php } ?>

            <a href="cadastrar.php" class="btn-cadastrar">Cadastrar cliente</a>

            <div class="table-section">
                <h2>Clientes cadastrados</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>CPF</th>
                            <th>Telefone</th>
                            <th>Cidade/UF</th>
                            <th>Login</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($clientes) > 0) { ?>
                        <?php foreach ($clientes as $c) { ?>
                        <tr>
                            <td><?php echo $c["id_cliente"]; ?></td>
                            <td><?php echo htmlspecialchars($c["nome"]); ?></td>
                            <td><?php echo htmlspecialchars($c["email"]); ?></td>
                            <td><?php echo htmlspecialchars($c["cpf"] ?? ""); ?></td>
                            <td><?php echo htmlspecialchars($c["telefone"] ?? ""); ?></td>
                            <td>
                                <?php
                                echo htmlspecialchars($c["cidade"] ?? "");
                                echo $c["uf"] ? " / " . htmlspecialchars($c["uf"]) : "";
                                ?>
                            </td>
                            <td>
                                <?php if ($c["ativo"] == 1) { ?>
                                    <span class="badge-ativo">Ativo</span>
                                <?php } else { ?>
                                    <span class="badge-inativo">Inativo</span>
                                <?php } ?>
                            </td>
                            <td>
                                <a href="alterar.php?id=<?php echo $c['id_cliente']; ?>"
                                   class="btn-alterar">Alterar</a>
                            </td>
                            <td>
                                <form action="excluir.php" method="POST"
                                      onsubmit="return confirm('Excluir este cliente? Os carrinhos dele também serão apagados (o login continua existindo).');">
                                    <input type="hidden" name="acao" value="excluir">
                                    <input type="hidden" name="id_cliente"
                                           value="<?php echo $c['id_cliente']; ?>">
                                    <button type="submit" class="btn-excluir">Excluir</button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="9">Nenhum cliente cadastrado.</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
