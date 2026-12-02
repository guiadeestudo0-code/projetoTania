<?php
// cadastrar.php - cadastro de funcionário
require_once __DIR__ . "/../../model/Funcionario.php";

// logins que ainda podem ser ligados a um funcionário
$funcionario = new Funcionario();
$usuarios    = $funcionario->listarUsuariosDisponiveis();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Funcionário</title>
    <link rel="stylesheet" href="../../css/formulario.css">
</head>
<body>
    <h2>Cadastro de Funcionário</h2>

    <form action="../../controller/FuncionarioController.php" method="POST">
        <input type="hidden" name="acao" value="cadastrar">

        <label>Nome:</label>
        <input type="text" name="nome" required>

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

        <label>E-mail:</label>
        <input type="email" name="email">

        <div class="linha">
            <div>
                <label>Cargo:</label>
                <input type="text" name="cargo">
            </div>
            <div>
                <label>Salário (R$):</label>
                <input type="number" name="salario" step="0.01" min="0">
            </div>
        </div>

        <label>Login do sistema (opcional):</label>
        <select name="id_usuario">
            <option value="">Sem login</option>
            <?php foreach ($usuarios as $u) { ?>
                <option value="<?php echo $u['id_usuario']; ?>">
                    <?php echo htmlspecialchars($u['nome'] . " - " . $u['email'] . " (" . $u['perfil'] . ")"); ?>
                </option>
            <?php } ?>
        </select>
        <p class="dica">Aparecem os usuários que não são clientes e ainda não estão ligados a um funcionário.</p>

        <label>Status:</label>
        <select name="ativo">
            <option value="1">Ativo</option>
            <option value="0">Inativo</option>
        </select>

        <button type="submit">Cadastrar</button>
        <a href="listar.php" class="btn-cancelar">Voltar</a>
    </form>
</body>
</html>
