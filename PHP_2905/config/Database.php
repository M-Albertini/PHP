<?php
class database{
private $host = "localhost";
private $dbname = "BancoFacul";
private $usuario = "root";
private $senha = "1234";
//$porta = "3307";// Definir apenas para porta diferentes de 3306
private ?PDO $conexao = null;

public function conectar():PDO{
    if($this->conexao === null){
            try {

    $this->conexao = new PDO(
        "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4", //Se não for a porta padrão precisa ter o $porta
        $this->usuario,
        $this->senha
    );

    echo "Conexão realizada com sucesso";

} catch (PDOException $erro) {

    echo "Erro na conexão: " . $erro->getMessage();
  //echo "Erro na conexão: " { $erro->getMessage()}; //Mandeira diferente de fazer
}


    }
    return $this->conexao;

}
}

?>