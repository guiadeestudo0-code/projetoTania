<!--alterar.php-->
<?php
require_once __DIR__ . "/../../model/Usuario.php";

if(!isset($_GET["id"])){
    exit("ID não informado.");
}
$id = (int)$_GET["id"];

$usuario = new Usuario();
$dados = $usuario->buscarPorId($id);

if(!$dados){
    exit("Usuario não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <title>Alterar Usuário</title>
        <style>
    * {
        box-sizing: border-box;
    }
    body {
        font-family: Arial, sans-serif;
        background-color: #f1f5f9;
        margin: 0;
        padding: 40px 20px;
        color: #333;
    }
    h2 {
        text-align: center;
        color: #1e3a5f;
        margin-bottom: 25px;
    }
    form {
        background-color: white;
        max-width: 500px;
        margin: 0 auto;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    input[type="text"],
    input[type="email"],
    select {
        width: 100%;
        padding: 12px;
        margin-top: 8px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 15px;
        background-color: #fff;
    }
    input:focus,
    select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 4px rgba(37, 99, 235, 0.3);
    }
    button {
        background-color: #2563eb;
        color: white;
        border: none;
        padding: 12px 18px;
        border-radius: 6px;
        font-size: 15px;
        cursor: pointer;
        margin-top: 10px;
    }
    button:hover {
        background-color: #1d4ed8;
    }
    a {
        display: inline-block;
        background-color: #64748b;
        color: white;
        text-decoration: none;
        padding: 12px 18px;
        border-radius: 6px;
        margin-top: 10px;
        margin-left: 5px;
        font-size: 15px;
    }
    a:hover {
        background-color: #475569;
    }
    @media (max-width: 480px) {
        body {
            padding: 20px 12px;
        }
        form {
            padding: 20px;
        }
        button,
        a {
            width: 100%;
            text-align: center;
            margin-left: 0;
        }
    }
</style>
</head>
<body>
  <h2>Alterar Usuário</h2>
         <form action="../../controller/UsuarioController.php"
         method="POST">
         <input type="hidden" name="acao" value="alterar">
         <input type="hidden" name="id_usuario"
            value="<?php echo $dados['id_usuario'];?>">
                  Nome:<br>
                <input type="text" name="nome" 
                 value="<?php echo $dados['nome']?>"required>
                <br><br>
                  E-mail:<br>
                <input type="email" name="email" 
                value="<?php echo $dados['email']?>"required>
                <br><br>
                  Perfil:<br>
                <select name="perfil" required>
                    <option value="ADMIN" <?php echo $dados['perfil']=='ADMIN'
                    ?'selected': '' ?>>Administrador</option>
                    <option value="GERENTE" <?php echo $dados['perfil']=='GERENTE'
                    ?'selected': '' ?>>Gerente</option>
                    <option value="FUNCIONARIO" <?php echo $dados['perfil']=='FUNCIONARIO'
                    ?'selected': '' ?>>Funcionário</option>
                    <option value="CLIENTE" <?php echo $dados['perfil']=='CLIENTE'
                    ?'selected': '' ?>>Cliente</option>
              </select>
                 <br><br>
                 Status:<br>
                 <select name="ativo" required>
               <option value="1" <?php echo $dados['ativo'] == 1?'selected' : '' ?>>Ativo</option>
               <option value="0" <?php echo $dados['ativo'] == 0?'selected' : '' ?>>Inativo</option>
                </select>
                <br><br>
                <button type="submit">Salvar Alteração</button>
                <a href="../painel.php">Cancelar</a>
</form>
</body>
</html>








