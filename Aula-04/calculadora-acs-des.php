<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Acrescimo e Desconto</title>
</head>
<body>
<a href='index.php'>voltar</a>
    <h1>Calculadora de Acrescimo e Desconto</h1>
    <form action="" method="POST">
        <label>Valor Original: </label>
        <input type="number" name="Origi">
        <br>
        
        <label>Insira a porcentagem: </label>
        <input type= "number" name="porcentagem">
        <br>
        <label>Selecione a opção desejada: </label>
        <br>
        <select name='opcao'>
        <option value="Desconto">Desconto</option>
        <option value="Acrescimo">Acréscimo</option>
        <br>
        
        <br>
        <input type='submit' value="Enviar">
    </form>
    <?php
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $valor = $_POST['Origi'];
        $porcen = $_POST['porcentagem'];
        $opcao = $_POST["opcao"];
        echo"<br>";
        SWITCH ($opcao) {
            
        
        case "Acrescimo":
            $newvalor = ($valor/100)*$porcen;
            $absvalor = $valor+$newvalor;
            break;
        
        case "Desconto":
            $newvalor = ($valor/100)*$porcen;
            $absvalor = $valor-$newvalor;
            break;
        
        
    }
    echo"O Resultado da operação de seu ". $opcao. " foi: ". $absvalor. "<br>";
}
    ?>

    
       