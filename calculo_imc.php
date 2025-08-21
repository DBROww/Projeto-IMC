<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $nome = $_POST['nome'];
    $idade = $_POST['idade'];
    $altura = $_POST['altura'];
    $peso = $_POST['peso'];
    $IMC = $peso/ ($altura*$altura)*10000;
    if($IMC<18.5){
        $estado = "Magreza";
    }
    if($IMC>=18.5 && $IMC<25){
        $estado = "Normal";
    }
    if($IMC>=25 && $IMC<30){
        $estado = "Sobrepeso";
    }
    if($IMC>=30 && $IMC<40){
        $estado = "Obesidade";
    }
    if($IMC>40){
        $estado = "Obesidade grave";
    }
    
    
    echo "<h2>Olá $nome, você tem $idade anos e seu IMC é: " .round($IMC,2). "</h2>";
    echo "Seu <b>IMC </b> está classificado em: <b>$estado </b><br>";
?>
    <br><br><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQgHLf4cPJmejIfx8klzJmXiODluU_jJ59KxQ&s" alt="Tabela IMC" width="450" height="280">
    <br><a href="index.php">Clique aqui para voltar ao menu</a>
</body>
</html>