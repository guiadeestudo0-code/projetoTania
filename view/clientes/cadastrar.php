<?php
// cadastrar.php - cadastro de cliente
// O cliente usa um login (tabela usuario) com perfil CLIENTE.
// Primeiro cria-se o usuário (usuarios/cadastro.php) e aqui completam-se os dados.
require_once __DIR__ . "/../../model/Cliente.php";

$cliente  = new Cliente();
$usuarios = $cliente->listarUsuariosSemCliente();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Cliente</title>
    <link rel="stylesheet" href="../../css/formulario.css">
</head>
<body>
    <h2>Cadastro de Cliente</h2>

    <form action="../../controller/ClienteController.php" method="POST">
        <input type="hidden" name="acao" value="cadastrar">

        <label>Usuário (login) do cliente:</label>
        <select name="id_usuario" required>
            <option value="">Selecione...</option>
            <?php foreach ($usuarios as $u) { ?>
                <option value="<?php echo $u['id_usuario']; ?>">
                    <?php echo htmlspecialchars($u['nome'] . " - " . $u['email']); ?>
                </option>
            <?php } ?>
        </select>
        <?php if (count($usuarios) == 0) { ?>
            <p class="dica">Todos os usuários com perfil Cliente já têm cadastro.
               Crie um novo usuário em <a href="../usuarios/cadastro.php">Cadastro de Usuário</a>.</p>
        <?php } else { ?>
            <p class="dica">Aparecem os usuários com perfil Cliente que ainda não têm cadastro.</p>
        <?php } ?>

        <div class="linha">
            <div>
                <label>CPF:</label>
                <input type="text" name="cpf" placeholder="000.000.000-00" maxlength="14">
            </div>
            <div>
                <label>Telefone:</label>
                <input type="text" name="telefone" placeholder="(61) 90000-0000" maxlength="20">
            </div>
        </div>

        <label>Endereço:</label>
        <input type="text" name="endereco" maxlength="150">

        <div class="linha">
            <div>
                <label>Cidade:</label>
                <input type="text" name="cidade" maxlength="60">
            </div>
            <div>
                <label>UF:</label>
                <input type="text" name="uf" maxlength="2" placeholder="DF">
            </div>
            <div>
                <label>CEP:</label>
                <input type="text" name="cep" maxlength="9" placeholder="00000-000">
            </div>
        </div>

        <button type="submit">Cadastrar</button>
        <a href="listar.php" class="btn-cancelar">Voltar</a>
    </form>
</body>
</html>
