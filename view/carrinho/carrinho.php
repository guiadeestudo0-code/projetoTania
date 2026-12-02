<?php
// carrinho.php - carrinho do cliente logado + histórico de compras
session_start();

// precisa estar logado
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../usuarios/login.php");
    exit;
}

require_once __DIR__ . "/../../model/Cliente.php";
require_once __DIR__ . "/../../model/Carrinho.php";

$ehCliente = ($_SESSION["perfil"] == "CLIENTE");
$itens     = [];
$total     = 0;
$compras   = [];

if ($ehCliente) {
    $cliente    = new Cliente();
    $id_cliente = $cliente->obterIdCliente($_SESSION["id_usuario"]);

    $carrinho = new Carrinho();
    $aberto   = $carrinho->buscarAberto($id_cliente);

    if ($aberto) {
        $itens = $carrinho->listarItens($aberto["id_carrinho"]);
        $total = $carrinho->calcularTotal($aberto["id_carrinho"]);
    }

    // carrinhos finalizados ou cancelados = histórico
    foreach ($carrinho->listar($id_cliente) as $c) {
        if ($c["status"] != "ABERTO") {
            $compras[] = $c;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Carrinho</title>
    <link rel="stylesheet" href="../../css/loja.css">
</head>
<body>

    <div class="topo">
        <h1>Meu Carrinho</h1>
        <nav>
            <a href="loja.php">Continuar comprando</a>
            <a href="../../index.php">Início</a>
            <a href="../../controller/logout.php">Sair</a>
        </nav>
    </div>

    <div class="conteudo">

    <?php if (!$ehCliente) { ?>
        <div class="aviso">
            Você entrou como <b><?php echo htmlspecialchars($_SESSION["perfil"]); ?></b>.
            Para comprar, entre com um usuário de perfil <b>Cliente</b>.
        </div>
    <?php } else { ?>

        <div class="caixa">
            <h2>Itens no carrinho</h2>

            <?php if (count($itens) == 0) { ?>
                <p>Seu carrinho está vazio. <a href="loja.php">Ver produtos</a></p>
            <?php } else { ?>
                <table>
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th class="direita">Preço</th>
                            <th>Quantidade</th>
                            <th class="direita">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($itens as $item) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item["nome"]); ?></td>
                            <td class="direita">R$ <?php echo number_format($item["preco_unitario"], 2, ",", "."); ?></td>
                            <td>
                                <!-- alterar quantidade -->
                                <form action="../../controller/CarrinhoController.php" method="POST">
                                    <input type="hidden" name="acao" value="alterar_quantidade">
                                    <input type="hidden" name="id_produto" value="<?php echo $item['id_produto']; ?>">
                                    <input type="number" name="quantidade" min="1"
                                           max="<?php echo $item['estoque']; ?>"
                                           value="<?php echo $item['quantidade']; ?>">
                                    <button type="submit" class="btn btn-azul">Atualizar</button>
                                </form>
                            </td>
                            <td class="direita">R$ <?php echo number_format($item["subtotal"], 2, ",", "."); ?></td>
                            <td>
                                <!-- remover item -->
                                <form action="../../controller/CarrinhoController.php" method="POST">
                                    <input type="hidden" name="acao" value="remover">
                                    <input type="hidden" name="id_produto" value="<?php echo $item['id_produto']; ?>">
                                    <button type="submit" class="btn btn-vermelho">Remover</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>

                <p class="total">Total: R$ <?php echo number_format($total, 2, ",", "."); ?></p>

                <div class="acoes">
                    <form action="../../controller/CarrinhoController.php" method="POST"
                          onsubmit="return confirm('Remover todos os itens do carrinho?');">
                        <input type="hidden" name="acao" value="esvaziar">
                        <button type="submit" class="btn btn-cinza">Esvaziar carrinho</button>
                    </form>

                    <form action="../../controller/CarrinhoController.php" method="POST"
                          onsubmit="return confirm('Confirmar a compra?');">
                        <input type="hidden" name="acao" value="finalizar">
                        <button type="submit" class="btn btn-verde">Finalizar compra</button>
                    </form>
                </div>
            <?php } ?>
        </div>

        <div class="caixa">
            <h2>Minhas compras</h2>
            <?php if (count($compras) == 0) { ?>
                <p>Você ainda não finalizou nenhuma compra.</p>
            <?php } else { ?>
                <table>
                    <thead>
                        <tr>
                            <th>Pedido</th>
                            <th>Data</th>
                            <th>Itens</th>
                            <th class="direita">Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($compras as $c) { ?>
                        <tr>
                            <td>#<?php echo $c["id_carrinho"]; ?></td>
                            <td>
                                <?php
                                $data = $c["data_finalizacao"] ?? $c["data_criacao"];
                                echo date("d/m/Y H:i", strtotime($data));
                                ?>
                            </td>
                            <td><?php echo $c["itens"]; ?></td>
                            <td class="direita">R$ <?php echo number_format($c["total"], 2, ",", "."); ?></td>
                            <td>
                                <span class="badge-<?php echo strtolower($c['status']); ?>">
                                    <?php echo $c["status"]; ?>
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            <?php } ?>
        </div>

    <?php } ?>
    </div>

</body>
</html>
