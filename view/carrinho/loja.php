<?php
// loja.php - vitrine de produtos (qualquer pessoa pode ver;
// para colocar no carrinho é preciso fazer login como CLIENTE)
session_start();
require_once __DIR__ . "/../../model/Produto.php";
require_once __DIR__ . "/../../model/Categoria.php";
require_once __DIR__ . "/../../model/Cliente.php";
require_once __DIR__ . "/../../model/Carrinho.php";

// filtro por categoria: loja.php?categoria=2
$id_categoria = isset($_GET["categoria"]) ? (int)$_GET["categoria"] : null;

$produto    = new Produto();
$produtos   = $produto->listarAtivos($id_categoria);

$categoria  = new Categoria();
$categorias = $categoria->listar();

// quantidade de itens no carrinho, para mostrar no botão
$qtdCarrinho = 0;
if (isset($_SESSION["id_usuario"]) && $_SESSION["perfil"] == "CLIENTE") {
    $cliente  = new Cliente();
    $dadosCli = $cliente->buscarPorUsuario($_SESSION["id_usuario"]);
    if ($dadosCli) {
        $carrinho = new Carrinho();
        $aberto   = $carrinho->buscarAberto($dadosCli["id_cliente"]);
        if ($aberto) {
            $qtdCarrinho = $carrinho->contarUnidades($aberto["id_carrinho"]);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja</title>
    <link rel="stylesheet" href="../../css/loja.css">
</head>
<body>

    <div class="topo">
        <h1>Loja</h1>
        <nav>
            <a href="../../index.php">Início</a>
            <?php if (isset($_SESSION["id_usuario"])) { ?>
                <span>Olá, <?php echo htmlspecialchars($_SESSION["nome"]); ?></span>
                <a href="../../controller/logout.php">Sair</a>
            <?php } else { ?>
                <a href="../usuarios/login.php">Entrar</a>
            <?php } ?>
            <a href="carrinho.php" class="btn-carrinho">Carrinho (<?php echo $qtdCarrinho; ?>)</a>
        </nav>
    </div>

    <div class="conteudo">
        <h2>Produtos</h2>

        <!-- FILTRO POR CATEGORIA -->
        <div class="filtro">
            <a href="loja.php" class="<?php echo !$id_categoria ? 'ativo' : ''; ?>">Todas</a>
            <?php foreach ($categorias as $c) { ?>
                <a href="loja.php?categoria=<?php echo $c['id_categoria']; ?>"
                   class="<?php echo $id_categoria == $c['id_categoria'] ? 'ativo' : ''; ?>">
                    <?php echo htmlspecialchars($c['nome']); ?>
                </a>
            <?php } ?>
        </div>

        <!-- VITRINE -->
        <div class="vitrine">
        <?php if (count($produtos) == 0) { ?>
            <p>Nenhum produto disponível.</p>
        <?php } ?>

        <?php foreach ($produtos as $p) { ?>
            <div class="produto">
                <?php if ($p["imagem"]) { ?>
                    <img src="../../imagem/<?php echo htmlspecialchars($p['imagem']); ?>"
                         alt="<?php echo htmlspecialchars($p['nome']); ?>">
                <?php } else { ?>
                    <div class="sem-imagem">Sem imagem</div>
                <?php } ?>

                <span class="categoria"><?php echo htmlspecialchars($p["categoria"]); ?></span>
                <h3><?php echo htmlspecialchars($p["nome"]); ?></h3>
                <p class="descricao"><?php echo htmlspecialchars($p["descricao"] ?? ""); ?></p>
                <span class="preco">R$ <?php echo number_format($p["preco"], 2, ",", "."); ?></span>

                <?php if ($p["estoque"] > 0) { ?>
                    <span class="estoque"><?php echo $p["estoque"]; ?> em estoque</span>
                    <form action="../../controller/CarrinhoController.php" method="POST">
                        <input type="hidden" name="acao" value="adicionar">
                        <input type="hidden" name="id_produto" value="<?php echo $p['id_produto']; ?>">
                        <input type="number" name="quantidade" value="1" min="1"
                               max="<?php echo $p['estoque']; ?>">
                        <button type="submit" class="btn btn-verde">Adicionar</button>
                    </form>
                <?php } else { ?>
                    <span class="estoque">Esgotado</span>
                    <button class="btn" disabled>Indisponível</button>
                <?php } ?>
            </div>
        <?php } ?>
        </div>
    </div>

</body>
</html>
