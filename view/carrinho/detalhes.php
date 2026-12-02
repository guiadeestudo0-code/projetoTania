<?php
// detalhes.php - itens de um carrinho / pedido (painel)
session_start();
require_once __DIR__ . "/../../model/Carrinho.php";

if (!isset($_GET["id"])) {
    exit("ID não informado.");
}
$id = (int)$_GET["id"];

$carrinho = new Carrinho();
$dados    = $carrinho->buscarPorId($id);

if (!$dados) {
    exit("Carrinho não encontrado.");
}

$itens = $carrinho->listarItens($id);
$total = $carrinho->calcularTotal($id);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho #<?php echo $id; ?> - Painel</title>
    <link rel="stylesheet" href="../../css/painel.css">
</head>
<body>

    <?php include __DIR__ . "/../includes/menu.php"; ?>

    <div class="main-content">
        <header>
            <h1>Carrinho #<?php echo $id; ?></h1>
            <div class="user-info">
                Bem-vindo, <span><?php echo $_SESSION["nome"] ?? "Visitante"; ?></span>
                <span><?php echo $_SESSION["perfil"] ?? ""; ?></span>
            </div>
        </header>

        <div class="dashboard-container">
            <a href="listar.php" class="btn-voltar">Voltar</a>

            <div class="table-section">
                <h2>
                    Cliente: <?php echo htmlspecialchars($dados["cliente"] . " (" . $dados["email"] . ")"); ?>
                    &nbsp;
                    <span class="badge-<?php echo strtolower($dados['status']); ?>">
                        <?php echo $dados["status"]; ?>
                    </span>
                </h2>

                <table>
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th class="direita">Preço unitário</th>
                            <th class="direita">Quantidade</th>
                            <th class="direita">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($itens) > 0) { ?>
                        <?php foreach ($itens as $item) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item["nome"]); ?></td>
                            <td class="direita">R$ <?php echo number_format($item["preco_unitario"], 2, ",", "."); ?></td>
                            <td class="direita"><?php echo $item["quantidade"]; ?></td>
                            <td class="direita">R$ <?php echo number_format($item["subtotal"], 2, ",", "."); ?></td>
                        </tr>
                        <?php } ?>
                        <tr>
                            <th colspan="3" class="direita">Total</th>
                            <th class="direita">R$ <?php echo number_format($total, 2, ",", "."); ?></th>
                        </tr>
                    <?php } else { ?>
                        <tr>
                            <td colspan="4">Carrinho sem itens.</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>

                <?php if ($dados["status"] == "ABERTO") { ?>
                    <br>
                    <form action="../../controller/CarrinhoController.php" method="POST"
                          onsubmit="return confirm('Cancelar este carrinho?');">
                        <input type="hidden" name="acao" value="cancelar">
                        <input type="hidden" name="id_carrinho" value="<?php echo $id; ?>">
                        <button type="submit" class="btn-excluir">Cancelar carrinho</button>
                    </form>
                <?php } ?>
            </div>
        </div>
    </div>

</body>
</html>
