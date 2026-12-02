<?php
// alterar.php - alterar funcionário
require_once __DIR__ . "/../../model/Funcionario.php";

if (!isset($_GET["id"])) {
    exit("ID não informado.");
}
$id = (int)$_GET["id"];

$funcionario = new Funcionario();
$dados = $funcionario->buscarPorId($id);

if (!$dados) {
    exit("Funcionário não encontrado.");
}

// logins disponíveis + o que já está ligado a este funcionário
$usuarios = $funcionario->listarUsuariosDisponiveis($dados["id_usuario"]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Alterar Funcionário</title>
    <link rel="stylesheet" href="../../css/formulario.css">
</head>
<body>
    <h2>Alterar Funcionário</h2>

    <form action="../../controller/FuncionarioController.php" method="POST">
        <input type="hidden" name="acao" value="alterar">
        <input type="hidden" name="id_funcionario" value="<?php echo $dados['id_funcionario']; ?>">

        <label>Nome:</label>
        <input type="text" name="nome" required
               value="<?php echo htmlspecialchars($dados['nome']); ?>">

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

        <label>E-mail:</label>
        <input type="email" name="email"
               value="<?php echo htmlspecialchars($dados['email'] ?? ''); ?>">

        <div class="linha">
            <div>
                <label>Cargo:</label>
                <input type="text" name="cargo"
                       value="<?php echo htmlspecialchars($dados['cargo'] ?? ''); ?>">
            </div>
            <div>
                <label>Salário (R$):</label>
                <input type="number" name="salario" step="0.01" min="0"
                       value="<?php echo htmlspecialchars($dados['salario'] ?? ''); ?>">
            </div>
        </div>

        <label>Login do sistema (opcional):</label>
        <select name="id_usuario">
            <option value="">Sem login</option>
            <?php foreach ($usuarios as $u) { ?>
                <option value="<?php echo $u['id_usuario']; ?>"
                    <?php echo $u['id_usuario'] == $dados['id_usuario'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($u['nome'] . " - " . $u['email'] . " (" . $u['perfil'] . ")"); ?>
                </option>
            <?php } ?>
        </select>

        <label>Status:</label>
        <select name="ativo">
            <option value="1" <?php echo $dados['ativo'] == 1 ? 'selected' : ''; ?>>Ativo</option>
            <option value="0" <?php echo $dados['ativo'] == 0 ? 'selected' : ''; ?>>Inativo</option>
        </select>

        <button type="submit">Salvar Alteração</button>
        <a href="listar.php" class="btn-cancelar">Cancelar</a>
    </form>
</body>
</html>
