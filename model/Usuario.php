<!-- Usuario.php -->
 <?php
require_once __DIR__."/../conexao/conexao.php";

class Usuario{
  public function cadastrar($nome,$email,$senha,
                           $perfil, $ativo) {
    global $conexao;
    $sql="INSERT INTO usuario
            (nome, email, senha, perfil, ativo)
            VALUES
            (:nome,:email,:senha,:perfil,:ativo)";

    $stmt = $conexao->prepare($sql);

    $stmt->bindValue(":nome",  $nome);
    $stmt->bindValue(":email", $email);
    $stmt->bindValue(":senha", $senha); 
    $stmt->bindValue(":perfil", $perfil);
    $stmt->bindValue(":ativo",  $ativo);

    return $stmt->execute();
 }//fim do método cadastra

 public function buscarPorEmail($email,$senha){
      global $conexao;
        $sql= "SELECT id_usuario, nome, email, senha, perfil, ativo
                FROM usuario
                WHERE email = :email and senha=:senha
                LIMIT 1";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":email",$email);
        $stmt->bindValue(":senha",$senha);
        $stmt->execute();
  
       return $stmt->fetch(PDO::FETCH_ASSOC);
    }//fim do método buscarPorEmail



    public function listar(){
        global $conexao;

        $sql = "SELECT id_usuario, nome, email, perfil, ativo
                FROM usuario";

        $stmt = $conexao->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }//fim do método listar   


        
public function excluir($id_usuario){
    global $conexao;

    $sql = "DELETE FROM usuario WHERE id_usuario = :id_usuario";

    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(":id_usuario", $id_usuario);

    return $stmt->execute();
}

/* BUSCAR USUÁRIO PELO ID */
public function buscarPorId($id_usuario){
    global $conexao;
    $sql = "SELECT * FROM usuario WHERE id_usuario = :id";

    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(":id", $id_usuario);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}




/* ALTERAR USUÁRIO */
public function alterar($id_usuario, $nome, $email, $perfil, $ativo){
    global $conexao;
    $sql = "UPDATE usuario
            SET nome = :nome,
                email = :email,
                perfil = :perfil,
                ativo = :ativo
            WHERE id_usuario = :id_usuario";

    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(":id_usuario", $id_usuario);
    $stmt->bindValue(":nome", $nome);
    $stmt->bindValue(":email", $email);
    $stmt->bindValue(":perfil", $perfil);
    $stmt->bindValue(":ativo", $ativo);

    return $stmt->execute();
}// fim do método alterar


}//fim da classe