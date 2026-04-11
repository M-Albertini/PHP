<?php
//echo $_POST['nome'];

if($_SERVER['REQUEST_METHOD'] == "POST"){ // Valida o metodo que esta sendo carregado se foi via POST
   // $nome = $_POST["nome"];//V1
   $email = filter_input(INPUT_POST,'email', FILTER_VALIDATE_EMAIL);//A primeira valida informa que o inputa será filtrado, o segundo filter faz a validação se o e-mail funciona
   $nome = htmlspecialchars($_POST["nome"]);// DEclara Faz com que os caracters especiais não entra executando apenas é impresso
echo "<p>Valores recebidos: nome $nome - email: $email</p>";

if (empty($nome)) {//valida se o campo esta vazio

    echo " o campo nome deve ser preenchido!";

    } 
    if(empty($email)){
        echo "E-mail deve ser preenchido!";
    }
      
     if(empty($POST["idade"])) {
        $idade = $_POST["idade"];
    }

}
foreach($_POST as $key => $value) {//Ke
    
   
    if($key == "idade"){

    if($idade >= 18){
        echo "Idade: $idade \n Maior de idade";
    }else {
        echo "Idade: $idade \n Menor de idade";
    }
    echo "<p> $key: $value </p>";

    }
}
    
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro acadêmico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">Sistema Acadêmico</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#">Cadastro</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Consultas</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Relatórios</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h1 class="h4 mb-0">Formulário de cadastro</h1>
        </div>

        <div class="card-body">
            <p class="text-muted">
                Preencha os dados abaixo. O formulário será utilizado para demonstrar validação em PHP.
            </p>

            <form method="post" action="">

                <div class="mb-3">
                    <label for="nome" class="form-label">Nome completo</label>
                    <input type="text" class="form-control" id="nome" name="nome" value="">
                    <div class="text-danger small"></div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Qual seu melhor E-mail</label>
                    <input type="mail" class="form-control" id="email" name="email" value="" min = 0> 
                    <div class="text-danger small"></div>
                </div>

                <div class="mb-3">
                    <label for="idade" class="form-label">Qual sua idade?</label>
                    <input type="number" class="form-control" id="idade" name="idade" value="">
                    <div class="text-danger small"></div>
                </div>
                
                <div class="mb-3">
                    <label for="curso" class="form-label">Qual seu curso?</label>
                    <select name="curso" id="curso" class= "form-select">
                        <option value="">Selecione...</option> <!--Exibição padrão-->
                        <option value="ADS">Analise e Desenvolvimento de sistemas</option>
                        <option value="BES">Bacharelado Engenharia da computação</option>
                        <option value="CC">Ciencia da computação</option> <!--Colocar um selected dps do value deixa o valor como padrão-->
                    </select>
                    <div class="text-danger small"></div>
                </div>

            <button type="submit" class="btn btn-success">Enviar cadastro</button>
            </form>
        </div> 
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>