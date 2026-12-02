<?php
// alterar.php - alterar cliente
require_once __DIR__ . "/../../model/Cliente.php";

if (!isset($_GET["id"])) {
    exit("ID não informado.");
}
$id = (int)$_GET["id"];

$cliente = new Cliente();
$dados = $cliente->buscarPorId($id);

if (!$dados) {
    exit("Cliente não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Alterar Cliente</title>
    <link rel="stylesheet" href="../../css/formulario.css">
</head>
<body>
    <h2>Alterar Cliente</h2>

    <form action="../../controller/ClienteController.php" method="POST">
        <input type="hidden" name="acao" value="alterar">
        <input type="hidden" name="id_cliente" value="<?php echo $dados['id_cliente']; ?>">

        <!-- nome e e-mail ficam na tabela usuario: altere pelo painel de Usuários -->
        <label>Nome:</label>
        <input type="text" value="<?php echo htmlspecialchars($dados['nome']); ?>" disabled>
        <label>E-mail:</label>
        <input type="email" value="<?php echo htmlspecialchars($dados['email']); ?>" disabled>
        <p class="dica">Nome e e-mail são alterados na tela de Usuários.</p>

        <div class="linha">
            <div>
                <label>CPF:</label>
                <input type="text" name="cpf" maxlength="14"
                       value="<?php echo htmlspecialchars($dados['cpf'] ?? ''); ?>">
            </div>
            <div>
                <label>Telefone:</label>
                <input type="text" name="telefone" maxlength="20"
                       value="<?php echo htmlspecialchars($dados['telefone'] ?? ''); ?>">
            </div>
        </div>

        <label>Endereço:</label>
        <input type="text" name="endereco" maxlength="150"
               value="<?php echo htmlspecialchars($dados['endereco'] ?? ''); ?>">

        <div class="linha">
            <div>
                <label>Cidade:</label>
                <input type="text" name="cidade" maxlength="60"
                       value="<?php echo htmlspecialchars($dados['cidade'] ?? ''); ?>">
            </div>
            <div>
                <label>UF:</label>
                <input type="text" name="uf" maxlength="2"
                       value="<?php echo htmlspecialchars($dados['uf'] ?? ''); ?>">
            </div>
            <div>
                <label>CEP:</label>
                <input type="text" name="cep" maxlength="9"
                       value="<?php echo htmlspecialchars($dados['cep'] ?? ''); ?>">
            </div>
        </div>

        <button type="submit">Salvar Alteração</button>
        <a href="listar.php" class="btn-cancelar">Cancelar</a>
    </form>
</body>
</html>
