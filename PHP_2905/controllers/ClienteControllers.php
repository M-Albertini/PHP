<?php
    //Validações são na controller
    require_once __DIR__."/../models/Cliente.php";

    class ClienteControllers{
        
    public function cadastrar():array{
        if($_SERVER["REQUEST_METHOD"] !== "POST"){


        return[//um array de 2 posições
            "sucesso" => false,
            "mensagem" => "Requisição invalida"
        ];
        }
        $nome = trim($_POST["nome"]?? "");
        $telefone = trim($_POST["telefone"]?? "");
        $email = trim($_POST["email"]?? "");
        if(empty($nome) || empty($telefone) || empty($email)){

        return[
            "sucesso" => false,
            "mensagem" =>"Todos os campos devem ser preenchidos"
        ];
        } 
        
        try {
            $cliente = new Clientes($nome, $email, $telefone);
            $cliente->salvar();
            return[
                "sucesso" => true,
                "mensagem" =>"Cliente cadastradi com sucesso!"
            ];
            }catch(PDOException $erro){
                return["
                sucesso" => false,
                "mensagem" =>"{$erro->getMessage()}"];
            }
            
    }
    }


?>