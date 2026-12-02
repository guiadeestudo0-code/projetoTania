<?php
// menu.php - menu lateral do painel, usado nas telas de listagem.
// Os links partem de uma pasta dentro de view/ (ex.: view/produtos/).
// Para adicionar uma tela nova ao painel, acrescente uma linha <li> aqui.
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <h2>Painel Admin</h2>
    </div>
    <ul class="sidebar-menu">
        <li><a href="../painel.php">Usuários</a></li>
        <li><a href="../clientes/listar.php">Clientes</a></li>
        <li><a href="../funcionarios/listar.php">Funcionários</a></li>
        <li><a href="../categorias/listar.php">Categorias</a></li>
        <li><a href="../produtos/listar.php">Produtos</a></li>
        <li><a href="../carrinho/listar.php">Carrinhos / Pedidos</a></li>
        <li><a href="../carrinho/loja.php">Ver loja</a></li>
    </ul>
    <div class="sidebar-footer">
        <a href="../../index.php">Tela Principal</a>
        <a href="../../controller/logout.php">Sair do Sistema</a>
    </div>
</aside>
