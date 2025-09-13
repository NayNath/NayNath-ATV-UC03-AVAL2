<?php
$mensagem = "";
$mensagemSplice = "";
$mensagemPop = "";
$mensagemSearch = "";
$mensagemMap = "";
$mensagemFiltro = "";


$cores = [
    "cor1"=> $_GET["cor1"],
    "cor2"=> $_GET["cor2"],
    "cor3"=> $_GET["cor3"],
    "cor4"=> $_GET["cor4"],
    "cor5"=> $_GET["cor5"],
];

/*1) Criar um array qualquer com conteúdo em PHP, contendo cinco elementos.
 Mostrar os cinco elementos do array usando estruturas de repetição.*/
foreach ($cores as $cor) {
    $mensagem .= "<li>".$cor."</li>";
}
/*2) Adicionar um elemento ao array na terceira posição. Mostrar os elementos do array usando
estruturas de repetição.*/
array_splice($cores,3, 1, "laranja" );

foreach ($cores as $cor) {
    $mensagemSplice .= "<li>".$cor."</li>";
}

/*3) Excluir um elemento do array na última posição.
Mostrar os elementos do array usando estruturas de repetição.*/

$remover = array_pop($cores);
foreach ($cores as $cor) {
    $mensagemPop .= "<li>".$cor."</li>";
}

//4) Criar um código que utilize o array filter ou array search ou array map.
//array search
if (array_search("vermelho", $cores)){
    $key = array_search("vermelho", $cores);
    $mensagemSearch .= "Vermelho => ". $key;
}

//array map
function maiusculo($corMaiusculo) {
    return "<li>".strtoupper($corMaiusculo)."</li>";
}

$map = array_map('maiusculo',$cores);

foreach ($map as $cor) {
   $mensagemMap .= "<li>".$cor."</li>";
}

//array filter
function contador($contar){
    return array_filter($contar, function($item){
        return strlen($item) <= 7;

    });
}    
$filtro = contador($cores);

foreach ($filtro as $cor) {
    $mensagemFiltro .=  "<li>".$cor."</li>";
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
        <h3>Array</h3>
        <?php
            echo $mensagem;
        ?>

        <h3>Array Splice</h3>
        <?php
            echo $mensagemSplice;
        ?>

        <h3>Array Pop</h3>
        <?php
            echo $mensagemPop;
        ?>

        <h3>Array Search</h3>
        <?php
            echo $mensagemSearch;
        ?>

        <h3>Array Map</h3>
        <?php
            echo $mensagemMap;
        ?>

        <h3>Array Filter</h3>
        <?php
            echo $mensagemFiltro;
        ?>
    </ul>
    <form action="./../indexA.html">
        <button type="submit">Voltar para inserir mais cores</button>
    </form>

    <form action="./../index.html">
        <button type="submit"> Voltar ao início</button>
    </form>
</body>
</html>
