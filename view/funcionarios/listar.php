<?php
// listar.php - lista de funcionários
session_start();

// Opcional: liberar só para quem está logado (igual ao painel.php)
/*
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../usuarios/login.php");
    exit;
}
*/

require_once __DIR__ . "/../../model/Funcionario.php";

$funcionario  = new Funcionario();
$funcionarios = $funcionario->listar();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcionários - Painel</title>
    <link rel="stylesheet" href="../../css/painel.css">
</head>
<body>

    <?php include __DIR__ . "/../includes/menu.php"; ?>

    <div class="main-content">
        <header>
            <h1>Funcionários</h1>
            <div class="user-info">
                Bem-vindo, <span><?php echo $_SESSION["nome"] ?? "Visitante"; ?></span>
                <span><?php echo $_SESSION["perfil"] ?? ""; ?></span>
            </div>
        </header>

        <div class="dashboard-container">

            <?php if (($_GET["mensagem"] ?? "") == "excluido") { ?>
                <div class="mensagem">Funcionário excluído com sucesso.</div>
            <?php } ?>

            <a href="cadastrar.php" class="btn-cadastrar">Cadastrar funcionário</a>

            <div class="table-section">
                <h2>Funcionários cadastrados</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Cargo</th>
                            <th>E-mail</th>
                            <th>Telefone</th>
                            <th class="direita">Salário</th>
                            <th>Login</th>
                            <th>Status</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($funcionarios) > 0) { ?>
                        <?php foreach ($funcionarios as $f) { ?>
                        <tr>
                            <td><?php echo $f["id_funcionario"]; ?></td>
                            <td><?php echo htmlspecialchars($f["nome"]); ?></td>
                            <td><?php echo htmlspecialchars($f["cargo"] ?? ""); ?></td>
                            <td><?php echo htmlspecialchars($f["email"] ?? ""); ?></td>
                            <td><?php echo htmlspecialchars($f["telefone"] ?? ""); ?></td>
                            <td class="direita">
                                <?php echo $f["salario"] !== null
                                    ? "R$ " . number_format($f["salario"], 2, ",", ".")
                                    : ""; ?>
                            </td>
                            <td><?php echo htmlspecialchars($f["login"] ?? "sem login"); ?></td>
                            <td>
                                <?php if ($f["ativo"] == 1) { ?>
                                    <span class="badge-ativo">Ativo</span>
                                <?php } else { ?>
                                    <span class="badge-inativo">Inativo</span>
                                <?php } ?>
                            </td>
                            <td>
                                <a href="alterar.php?id=<?php echo $f['id_funcionario']; ?>"
                                   class="btn-alterar">Alterar</a>
                            </td>
                            <td>
                                <form action="excluir.php" method="POST"
                                      onsubmit="return confirm('Deseja excluir este funcionário?');">
                                    <input type="hidden" name="acao" value="excluir">
                                    <input type="hidden" name="id_funcionario"
                                           value="<?php echo $f['id_funcionario']; ?>">
                                    <button type="submit" class="btn-excluir">Excluir</button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="10">Nenhum funcionário cadastrado.</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
