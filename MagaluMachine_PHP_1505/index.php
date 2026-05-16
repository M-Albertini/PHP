<?php
    //importa o arquivo onde as classes estão
    require_once('Cliente.php');
    $cliente = new Cliente("Maria da Silva", "maria@email.com");

    //$cliente ->nome = "Maria";
    //$cliente ->email = "maria@email.com.br";

    echo $cliente->nome;

    require_once('produtos.php');


    $prod =new Produto();
    $prod->nome = "Seda - pacote";
    $prod->preco = 3.50;

    echo"<p> {$prod->exibirresumo()} </p>";
    echo "<p> Desconto: {$prod -> calcularDesconto(10)} </p>"


?>