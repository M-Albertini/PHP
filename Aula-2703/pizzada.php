<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <meta charset="UTF-8">
    <title>Pizzaria do tinão</title>
</head>
<body>
</html>
<h1>Pizzaria do tinão</h1>

<form method="post">
    <p>Qual seu nome?</p>
    <input type="text" name="NomeCLiente" step="0.1"><br><br>
    <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    
  </div>




    Nota 2: <input type="number" name="nota2" step="0.1"><br><br>
    Nota 3: <input type="number" name="nota3" step="0.1"><br><br>

    

    <div>
    <p>Tamanho do pedido:</p>

    <input type="radio" id="pequeno" name="tamanho" value="pequeno">
    <label for="pequeno">Pequeno</label>

    <input type="radio" id="medio" name="tamanho" value="medio">
    <label for="medio">Médio</label>

    <input type="radio" id="grande" name="tamanho" value="grande">
    <label for="grande">Grande</label>

    

</div>
<div>
    <p>Adicionais desejados:</p>

    <input type="checkbox" id="queijo" name="adicionais" value="queijo">
    <label for="queijo">Queijo extra</label>

    <input type="checkbox" id="bacon" name="adicionais" value="bacon">
    <label for="bacon">Bacon</label>

    <input type="checkbox" id="molho" name="adicionais" value="molho">
    <label for="molho">Molho especial</label>
</div>
<div>
    <button type="submit">Finalizar pedido Média</button>
</div>
</form>

<?php  
if (isset($_POST["NomeCLiente"])) {
    
    $tamanho = $_POST['tamanho'];
        echo ($tamanho);

    $nome = $_POST["NomeCLiente"];
        echo ($nome);

    $adicionais = $_POST["adicionais"];
        echo($adicionais);
    

    /*
    $notas = array(
        $_POST["nota1"],
        $_POST["nota2"],
        $_POST["nota3"]
    );

    $soma = 0;

    foreach ($notas as $nota) {//atribui o valor na variavel "nota" 
        $soma += $nota;        //Assim pode usar o valor para algo
    }                          // ao fim reseta o valor 

    $media = $soma / count($notas);//assim garante que a divisão sempre será pela quantidade total de notas a serem digitadas.

    echo "<h2>Resultado</h2>";
    echo "Notas: " . implode(", ", $notas) . "<br>";
    echo "Média: " . number_format($media, 2, ",", ".") . "<br>";

    if ($media >= 6) {
        echo "Situação: APROVADO";
    } else {
        echo "Situação: REPROVADO";
    }*/
}
?>

</body>
</html>