<?php
class Produto{

public string $nome;
public float $preco;

    //Metodo que retorna string (texto)
    public function exibirResumo(): string{
        return "Produto: nome{$this->nome}, Preço: {$this->preco}";
    }


    //Metodo com paramestros
    public function calcularDesconto(float $percentual): float{
        return ($this ->preco * $percentual)/100;
}
}


?>