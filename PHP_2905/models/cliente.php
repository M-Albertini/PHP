<?php 
    require_once __DIR__."/../config/Database.php"; //REvisando o caminho
    //_DIR__ ele valida o caminho do servidor. Tem que ser usado para WEB

    class CLientes{

        private int $id;
        private string $nome;
        private string $telefone;
        private string $email;
        private PDO $conexao;

        public function __construct(string $nome, string $email, string $telefone)
        {
            $this->nome = $nome;
            $this->email = $email;
            $this->telefone =$telefone;
            $database =new Database();
            $this->conexao = $database->conectar();
    }

    public function salvar(){

    //inse o script sql no objeto $sql
    $sql ="insert into clientes (nome,email,telefone)
    values
    (
    :nome, 
    :email, 
    :telefone
    )";
      
    
    $stmt =$this->conexao->prepare($sql);// recebe as inforções e coloca no $sql
    $stmt->bindParam(":nome", $this->nome);// coloca em :nome, o valor da variavel que veio
    $stmt->bindParam(":email", $this->email);
    $stmt->bindParam(":telefone", $this->telefone);

    return $stmt ->execute();
    }
    
  
    }
?>