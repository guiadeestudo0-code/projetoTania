<?php
// CarrinhoController.php
session_start();
require_once '../model/Carrinho.php';
require_once '../model/Cliente.php';
require_once '../model/Produto.php';

$carrinho = new Carrinho();
$acao = $_POST["acao"] ?? "";

// mostra uma mensagem e vai para outra página
function avisar($mensagem, $destino){
    echo "<script>
        alert(" . json_encode($mensagem) . ");
        window.location.href = " . json_encode($destino) . ";
        </script>";
    exit;
}

//--------------------------------------
/* Cancelar carrinho (usado no painel, por ADMIN, GERENTE ou FUNCIONARIO) */
if ($acao == "cancelar") {
    if (!isset($_SESSION["perfil"]) || $_SESSION["perfil"] == "CLIENTE") {
        avisar("Acesso permitido só para a equipe da loja.", "../index.php");
    }
    $id_carrinho = (int)($_POST["id_carrinho"] ?? 0);
    $carrinho->cancelar($id_carrinho);
    avisar("Carrinho cancelado.", "../view/carrinho/listar.php");
}

//--------------------------------------
/* Daqui para baixo são ações da compra: precisa estar logado como CLIENTE */
if (!isset($_SESSION["id_usuario"])) {
    avisar("Faça o login para usar o carrinho.", "../view/usuarios/login.php");
}
if ($_SESSION["perfil"] != "CLIENTE") {
    avisar("Somente usuários com perfil Cliente podem comprar.", "../view/carrinho/loja.php");
}

$cliente     = new Cliente();
$id_cliente  = $cliente->obterIdCliente($_SESSION["id_usuario"]);
$id_carrinho = $carrinho->obterIdAberto($id_cliente);

//--------------------------------------
/* Adicionar produto ao carrinho */
if ($acao == "adicionar") {

    $id_produto = (int)($_POST["id_produto"] ?? 0);
    $quantidade = (int)($_POST["quantidade"] ?? 1);
    if ($quantidade < 1) {
        $quantidade = 1;
    }

    $produtoModel = new Produto();
    $dadosProduto = $produtoModel->buscarPorId($id_produto);

    if (!$dadosProduto || $dadosProduto["ativo"] != 1) {
        avisar("Produto não encontrado.", "../view/carrinho/loja.php");
    }

    // não deixa colocar mais do que tem no estoque
    $jaNoCarrinho = $carrinho->quantidadeNoCarrinho($id_carrinho, $id_produto);
    if ($jaNoCarrinho + $quantidade > $dadosProduto["estoque"]) {
        avisar("Estoque insuficiente. Disponível: " . $dadosProduto["estoque"] .
               " (você já tem " . $jaNoCarrinho . " no carrinho).",
               "../view/carrinho/loja.php");
    }

    $carrinho->adicionarItem($id_carrinho, $id_produto, $quantidade,
                             $dadosProduto["preco"]);
    avisar("Produto adicionado ao carrinho!", "../view/carrinho/loja.php");
}

//--------------------------------------
/* Alterar a quantidade de um item */
if ($acao == "alterar_quantidade") {

    $id_produto = (int)($_POST["id_produto"] ?? 0);
    $quantidade = (int)($_POST["quantidade"] ?? 0);

    $produtoModel = new Produto();
    $dadosProduto = $produtoModel->buscarPorId($id_produto);

    if ($dadosProduto && $quantidade > $dadosProduto["estoque"]) {
        avisar("Estoque insuficiente. Disponível: " . $dadosProduto["estoque"],
               "../view/carrinho/carrinho.php");
    }

    $carrinho->alterarQuantidade($id_carrinho, $id_produto, $quantidade);
    header("Location: ../view/carrinho/carrinho.php");
    exit;
}

//--------------------------------------
/* Remover um item */
if ($acao == "remover") {
    $id_produto = (int)($_POST["id_produto"] ?? 0);
    $carrinho->removerItem($id_carrinho, $id_produto);
    header("Location: ../view/carrinho/carrinho.php");
    exit;
}

//--------------------------------------
/* Esvaziar o carrinho */
if ($acao == "esvaziar") {
    $carrinho->esvaziar($id_carrinho);
    header("Location: ../view/carrinho/carrinho.php");
    exit;
}

//--------------------------------------
/* Finalizar a compra */
if ($acao == "finalizar") {
    try {
        $carrinho->finalizar($id_carrinho);
        avisar("Compra finalizada com sucesso! Pedido nº " . $id_carrinho,
               "../view/carrinho/carrinho.php");
    } catch (Exception $e) {
        avisar($e->getMessage(), "../view/carrinho/carrinho.php");
    }
}

echo "Ação inválida.";
?>
