<?php session_start();?>

<!DOCTYPE html>


<!-- saved from url=(0083)file:PROJETO8-site%20em%20HTML/index.html comentario-->
<html lang="pt-BR">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>SITE</title>
        <link rel="stylesheet" href="css/estilo.css">
   </head>
<body>
    <header>
        
<div>
     <h1>AM Motorsport</h1>
     <p>oficina mecânica - Nacionais e Importados </p>
</div>
<div class="user-info">
                Bem-vindo,
                <span>
                    <?php echo $_SESSION["nome"] ?? "Visitante";?>
                 </span>!
                 <span>
                    <?php echo $_SESSION["perfil"] ?? "Faça o login";?>
                 </span>!
                        
            
            <?php if(isset($_SESSION["id_usuario"])) { ?>
                    <!--Usuário logado-->
                    <a href="view/painel.php">Acessar sistema</a>
                    <br>
                    <a href="controller/logout.php">Sair</a>
                    <?php }else { ?>
                        <!-- Usuário não logado -->
                        <a href="view/usuarios/login.php">Login</a>
                        <?php } ?>
        
</div>
    <hr>
    </header>
                <!--conteúdo principal-->
<main>
    <div>
        <aside>
      <h2>Menu</h2>
      <nav>
        <ul>
            <li><a href="index.php">Início</a></li>
            <li><a href="view/pagina2.php">Serviços</a></li>
            <li><a href="view/pagina3.php">contato</a></li>
            <li><a href="view/curriculo.php">curriculo</a></li>
            <li><a href="view/carrinho/loja.php">Loja</a></li>
            <li><a href="view/carrinho/carrinho.php">Meu carrinho</a></li>
            
        </ul>
      </nav>
      <hr> 
      <h3>Navegue pelo site</h3>
      <p>
        Oficina especializada
        Injeção Eletronica</p>
        <p>Pressorização</p> 
        <p>coletores </p>
        <p>escapamentos em inóx.</p>
        
      
        </aside>
     <section>
        <h1>BEM-VINDO!</h1>
        <img src="andreoficina.jpeg" width="100%" height="180">
        <h2>
        <p>FAÇA SUA MANUTENÇÃO COM UM ESPECIALISTA</p>
        </h2>
     </section>
    </div>
    </main>
    <hr>
    <footer>
        <div>
              <h3>ANDRÉ MAIA MOTORSPORT</h3>
              <p>AGENDE SEU ORÇAMENTO</p>
              <p>Brasília-DF</p>
              <p>@am.motor.sport2026</p>
             Todos os direitos reservados<p></p>
        </div>
       
    </footer>
        

</body>
</html>