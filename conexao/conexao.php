<?php
// conexao.php
// (o comentário ficava fora do PHP e era enviado como HTML antes dos
//  redirecionamentos com header(); agora fica aqui dentro)

$host = "localhost";
$banco = "projetovespertino";
$usuario = "root";
$senha = "";

try {
    $conexao = new PDO(
    "mysql:host=$host;dbname=$banco;charset=utf8mb4",
     $usuario,$senha);

    $conexao->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: "
    .$e->getMessage());
}

?>
