<?php
/*B) Criar um algoritmo que receba 10 números e exiba
todos eles na tela. Use um array de números para auxiliar
a executar o algoritmo.
C) Criar um algoritmo que receba 10 números e exiba
todos eles na tela, mostrando quantos são pares e
quantos são ímpares. Use um array de números para auxiliar
a executar o algoritmo.*/
$mensagemImpar = "";
$mensagemPar = "";

$numeros = [
    "n1"=> $_GET["n1"],
    "n2"=> $_GET["n2"],
    "n3"=> $_GET["n3"],
    "n4"=> $_GET["n4"],
    "n5"=> $_GET["n5"],
    "n6"=> $_GET["n6"],
    "n7"=> $_GET["n7"],
    "n8"=> $_GET["n8"],
    "n9"=> $_GET["n9"],
    "n10"=> $_GET["n10"],
];

//remoção de duplcidade
$numerosLimp = array_unique($numeros);
function impar($var){
    return $var & 1;
}
function par($var){
    return !($var & 1);
}


$impar = array_filter($numerosLimp,"impar");
$par = array_filter($numerosLimp,"par");

$contadorImpar = count($impar);
foreach($impar as $valor){
    $mensagemImpar .= "<li>".$valor."</li>";
}

$contadorPar = count($par);
foreach($par as $valor){
    $mensagemPar .= "<li>".$valor."</li>";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./../css/estilo.css">
</head>
<body>
    <ul>
        <h2>Números Impares</h2>
        <?php
            echo $mensagemImpar;
            echo "Há ".$contadorImpar. " números impares.";
        ?>

        <h2>Números Pares</h2>
        <?php
            echo $mensagemPar;
            echo "Há ".$contadorPar. " números impares.";
        ?>
    </ul>

    <form action="./../indexBC.html">
        <button type="submit"> Voltar para inserir mais números</button>
    </form>
    <br>
    <form action="./../index.html">
        <button type="submit"> Voltar ao início</button>
    </form>
</body>
</html>