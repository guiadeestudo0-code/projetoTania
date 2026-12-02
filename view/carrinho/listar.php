<?php
// listar.php - carrinhos / pedidos de todos os clientes (painel)
session_start();

// Opcional: liberar só para quem está logado (igual ao painel.php)
/*
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../usuarios/login.php");
    exit;
}
*/

require_once __DIR__ . "/../../model/Carrinho.php";

$carrinho  = new Carrinho();
$carrinhos = $carrinho->listar();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinhos / Pedidos - Painel</title>
    <link rel="stylesheet" href="../../css/painel.css">
</head>
<body>

    <?php include __DIR__ . "/../includes/menu.php"; ?>

    <div class="main-content">
        <header>
            <h1>Carrinhos / Pedidos</h1>
            <div class="user-info">
                Bem-vindo, <span><?php echo $_SESSION["nome"] ?? "Visitante"; ?></span>
                <span><?php echo $_SESSION["perfil"] ?? ""; ?></span>
            </div>
        </header>

        <div class="dashboard-container">
            <div class="table-section">
                <h2>ABERTO = cliente ainda comprando · FINALIZADO = pedido concluído</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Nº</th>
                            <th>Cliente</th>
                            <th>Criado em</th>
                            <th>Finalizado em</th>
                            <th>Itens</th>
                            <th class="direita">Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($carrinhos) > 0) { ?>
                        <?php foreach ($carrinhos as $c) { ?>
                        <tr>
                            <td>#<?php echo $c["id_carrinho"]; ?></td>
                            <td><?php echo htmlspecialchars($c["cliente"]); ?></td>
                            <td><?php echo date("d/m/Y H:i", strtotime($c["data_criacao"])); ?></td>
                            <td>
                                <?php echo $c["data_finalizacao"]
                                    ? date("d/m/Y H:i", strtotime($c["data_finalizacao"]))
                                    : "-"; ?>
                            </td>
                            <td><?php echo $c["itens"]; ?></td>
                            <td class="direita">R$ <?php echo number_format($c["total"], 2, ",", "."); ?></td>
                            <td>
                                <span class="badge-<?php echo strtolower($c['status']); ?>">
                                    <?php echo $c["status"]; ?>
                                </span>
                            </td>
                            <td>
                                <a href="detalhes.php?id=<?php echo $c['id_carrinho']; ?>"
                                   class="btn-alterar">Ver itens</a>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="8">Nenhum carrinho criado ainda.</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
