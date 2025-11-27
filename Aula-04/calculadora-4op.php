<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de 4 Operações</title>
</head>
<body>
<a href='index.php'>voltar</a>
    <h1>Calculadora de 4 operações</h1>
    <form action="" method="POST">
        <label>Insira o primeiro valore: </label>
        <input type="number" name="primeiro">
        <br>
        
        <label>Insira o segundo valor: </label>
        <input type= "number" name="segundo">
        <br>
        <label>Selecione a operação desejada: </label>
        <br>
        <select name='opcao'>
        <option value="Adicao">Adicao</option>
        <option value="Subtracao">Subtracao</option>
        <option value="Multiplicacao">Multiplicacao</option>
        <option value="Divisao">Divisao</option>
        <br>
        
        <br>
        <input type='submit' value="Enviar">
    </form>
    <?php
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $primeiro = $_POST['primeiro'];
        $segundo = $_POST['segundo'];
        $opcao = $_POST["opcao"];
        echo"<br>";
        SWITCH ($opcao) {
            
        
        case "Adicao":
            $newvalor =$primeiro+$segundo;
            break;
        
        case "Subtracao":
            $newvalor =$primeiro-$segundo;
            break;
        case "Multiplicacao":
            $newvalor =$primeiro*$segundo ;
            break;
            case "Divisao":
            $newvalor =$primeiro/$segundo;
            break;
        
        
    }
    echo"O Resultado da operação de sua ". $opcao. " foi: ". $newvalor. "<br>";
}
    ?>