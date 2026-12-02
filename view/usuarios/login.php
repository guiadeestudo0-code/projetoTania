<!--login.php-->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Sistema</title>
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
margin-top: 20px;
border: none;
border-radius: 5px;
cursor: pointer;
font-size: 16px;
}
.btn-entrar {
background-color: #243b55;
color: white;
}
.btn-entrar:hover {
background-color: #141e30;
}
.btn-cadastrar {
background-color: #e4e6eb;
color: #333;
margin-top: 10px;
}
.btn-cadastrar:hover {
background-color: #d8dadf;
}
</style>
</head>
<body>
<form action="../../controller/UsuarioController.php" method="POST">
<h1>Entrar</h1>

<label for="email">E-mail</label>
<input type="email" name="email" placeholder="Digite seu e-mail" required>

<label for="senha">Senha</label>
<input type="password" name="senha" id="senha" placeholder="Digite sua senha" required>

<button type="submit" name="acao" value="login" class="btn-entrar">
Entrar
</button>

<button type="button" class="btn-cadastrar" onclick="window.location.href='cadastro.php'">
Cadastrar
</button>
</form>
</body>
</html>