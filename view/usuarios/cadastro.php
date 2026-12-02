<!-- cadastro.php -->
 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        form {
            background-color: white;
            width: 320px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        h1 {
            text-align: center;
            color: #243b55;
        }
        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 25px;
            background-color: #243b55;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #141e30;
        }

        input[type="radio"] {
        width: auto;
        margin-right: 5px;
        margin-left: 10px;
    }
    </style>
</head>
<body>


    <form action="../../controller/UsuarioController.php" method="POST">
   <h2 align=center>Cadastro de Usuário</h2>
    <label>Nome:</label>
    <input type="text" name="nome" required>
    <br><br>

    <label>E-mail:</label>
    <input type="email" name="email" required>
    <br><br>

    <label>Senha:</label>
    <input type="password" name="senha" required>
    <br><br>

    <label>Perfil:</label>
    <select name="perfil">
        <option value="CLIENTE">    Cliente</option>
        <option value="FUNCIONARIO">Funcionário</option>
        <option value="GERENTE">    Gerente</option>
        <option value="ADMIN">      Administrador</option>
    </select>

    <br><br>

    <label>Ativo:</label>
    <input type="radio" name="ativo" value="1" checked> Sim
    <input type="radio" name="ativo" value="0"> Não

    <br><br>
    <button type="submit">Cadastrar</button>

</form>
</body>
</html>