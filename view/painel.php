<?php session_start();

// Opcional: Verificar se o usuário está logado e se é admin (caso controle perfis)
/*
if (!isset($_SESSION["id_usuario"])) {
    header("Location: usuarios/login.php");
    exit;
}
*/


require_once "../model/Usuario.php";

$usuario = new Usuario();
$usuarios = $usuario->listar();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Sistema</title>
    <style>
        /* RESET E CONFIGURAÇÕES GERAIS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f6f9;
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* SIDEBAR (MENU LATERAL) */
        .sidebar {
            width: 260px;
            background-color: #243b55;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px;
        }

        .sidebar-brand h2 {
            font-size: 22px;
            text-align: center;
            margin-bottom: 30px;
            color: #00d2ff;
        }

        .sidebar-menu {
            list-style: none;
            flex-grow: 1;
        }

        .sidebar-menu li {
            margin-bottom: 10px;
        }

        .sidebar-menu a {
            color: #cfd8dc;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 6px;
            transition: 0.3s;
            font-size: 15px;
        }

        .sidebar-menu a:hover, .sidebar-menu li.active a {
            background-color: #141e30;
            color: #ffffff;
        }

        .sidebar-footer a {
            color: #ff6b6b;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
            transition: 0.3s;
            background-color: rgba(255, 107, 107, 0.1);
        }

        .sidebar-footer a:hover {
            background-color: rgba(255, 107, 107, 0.2);
        }

        /* CONTEÚDO PRINCIPAL */
        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        /* HEADER DO PAINEL */
        header {
            background-color: white;
            padding: 20px 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 24px;
            color: #333;
        }

        .user-info {
            font-size: 14px;
            color: #555;
        }

        .user-info span {
            font-weight: bold;
            color: #243b55;
        }

        /* CONTAINER DOS CARDS DE ESTATÍSTICAS */
        .dashboard-container {
            padding: 30px;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-left: 4px solid #243b55;
        }

        .card h3 {
            font-size: 14px;
            color: #777;
            margin-bottom: 8px;
        }

        .card .number {
            font-size: 24px;
            font-weight: bold;
            color: #243b55;
        }

        /* SEÇÃO DE TABELA RECENTE */
        .table-section {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .table-section h2 {
            font-size: 18px;
            color: #333;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            background-color: #f8f9fa;
            color: #333;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        .badge-ativo {
            background-color: #e1f5fe;
            color: #0288d1;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        /* CSS DOS BOTÕES EXCLUIR E ALTERAR */
.btn-alterar,
.btn-excluir {
display: inline-block;
padding: 8px 12px;
border: none;
border-radius: 5px;
text-decoration: none;
color: white;
cursor: pointer;
font-size: 14px;
}

.btn-alterar {
background-color: #0d6efd;
}

.btn-alterar:hover {
background-color: #0b5ed7;
}

.btn-excluir {
background-color: #dc3545;
}

.btn-excluir:hover {
background-color: #bb2d3b;
}
    </style>
</head>
<body>

    <!-- MENU LATERAL -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>Painel Admin</h2>
        </div>
        <ul class="sidebar-menu">
            <li class="active"><a href="painel.php">Usuários</a></li>
            <li><a href="clientes/listar.php">Clientes</a></li>
            <li><a href="funcionarios/listar.php">Funcionários</a></li>
            <li><a href="categorias/listar.php">Categorias</a></li>
            <li><a href="produtos/listar.php">Produtos</a></li>
            <li><a href="carrinho/listar.php">Carrinhos / Pedidos</a></li>
            <li><a href="carrinho/loja.php">Ver loja</a></li>
        </ul>
        <div class="sidebar-footer">
            <!-- Crie um arquivo logout.php se ainda não tiver para destruir a sessão -->
             <a href="../index.php">Tela Principal</a>
            <a href="../controller/logout.php">Sair do Sistema</a>
        </div>
    </aside>

    <!-- CONTEÚDO DA PÁGINA -->
    <div class="main-content">
        <!-- CABEÇALHO -->
        <header>
            <h1>Visão Geral</h1>
            <div class="user-info">
                Bem-vindo,
                <span>
                    <?php echo $_SESSION["nome"] ?? "Visitante";?>
                 </span>
                 <span>
                    <?php echo $_SESSION["perfil"] ??"Faça o login";?>
                    </span>!
            </div>
        </header>

        <!-- CORPO DO PAINEL -->
        <div class="dashboard-container">
            <a href="usuarios/cadastro.php"
                style="background-color:#0b5ed7;
                       color:white;
                       padding:10px 18px;
                       text-decoration:none;
                       border-radius:5px;
                       display:inline-block;
                       font-size:16px;">
                       Cadastrar
            </a>

            <!-- TABELA USUÁRIOS -->
            <div class="table-section">
                <h2> Usuários Cadastrados</h2>
               <table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Perfil</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        <?php if (count($usuarios) > 0) { ?>
            <?php foreach ($usuarios as $u) { ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($u['id_usuario']) ?>
                    </td>
                    <td>
                        <?php echo $u['nome']; ?>
                    </td>
                    <td>
                        <?php echo $u['email']; ?>
                    </td>
                    <td>
                        <?php echo $u['perfil']; ?>
                    </td>
                    <td>
                        <?php
                        if ($u['ativo'] == 1) {
                            echo '<span class="badge-ativo">Ativo</span>';
                        } else {
                            echo '<span class="badge-inativo">Inativo</span>';
                        }
                        ?>
                    </td>
                         <!--bOTÃo ALTERAR-->
                    <td>
                    <a href="usuarios/alterar.php?id=
                    <?php echo $u['id_usuario'] ?>"
                        class="btn-alterar">
                     Alterar
                    </a>
                 </td>
                 <td>
                    <!--botao excluir-->
                    <form action="usuarios/excluir.php" method="POST"
                    onsubmit="return confirm('Deseja Excluir?');">
                    <input type="hidden" name="acao" value="excluir">

                    <input type="hidden"
                     name="id_usuario"
                     value="<?php echo $u['id_usuario'] ?>">

                     <button type="submit" class="btn-excluir">
                        Excluir
                    </button>
             </form>
            </td>
         </tr>
            <?php } ?>

        <?php } else { ?>
            <tr>
                <td colspan="5">Nenhum usuário cadastrado.</td>
            </tr>
        <?php } ?>
    </tbody>
</table>
            </div>

        </div>
    </div>

</body>
</html>