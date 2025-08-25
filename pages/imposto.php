<?php


$renda = filter_input(INPUT_GET,"renda", FILTER_VALIDATE_FLOAT);

if($renda == false) {

    $mensagem = " O valor de renda é invalido.";
    
}
else {

    $imposto = $renda*7.5/100;
    $mensagem = "Senhor(ar) ".$_GET["nome"]." O imposto a ser ser pago é de: ".$imposto;}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Resultado</title>
    <link rel="stylesheet" href="./../css/estilo.css">
</head>
<body>
    <h1>Resultado do cálculo da área do triângulo</h1>
    
    <div id="valor">
        <p>
            <?=$mensagem?>
        </p>
    </div>
     
</body>
</html>