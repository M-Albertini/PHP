<html>
<body>
    <a href="notas.php">Clique aqui <br></a>
</body>
<body>
    <a href="pizzada.php">Pizzaria da UP <br></a>
</body>
</html>
<?php

    $frutas = array("Maça", "Banana", "Laranja");
    echo($frutas[0]);

    $pessoa = array(
        "nome" => "Ana",
        "idade" => 25,
        "cidade" => "Londrina"
    );

    echo ($pessoa ["nome"]);
   //echo ("Nome: " .$pessoa ["nome"]."<br>Idade: ".$pessoa["Idade"]); //É possivel fazer assim tambem, mas não é recomendado para sites responsivos
   //echo("<br>Cidade: {$pessoa["cidade"]}");
   

   foreach($frutas as $fruta){//Percorre o array
    echo "<p>".$fruta."</p>";
   }
   array_push($frutas, "Morango","Jujuba");// adiciono mais informação no array $frutas

    foreach($frutas as $fruta){ //Imprimo o array com os novos valores
    echo "<p>".$fruta."</p>";
    }
?>