<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de adição</title>
</head>
<body>
<a href='index.php'>voltar</a>
    <h1>Calculadora de Adição</h1>
    <form action="" method="post">
        <label>Numero 1:</label>
        <input type="number" name="numero1">
        <br>
        <label>Numero 2:</label>
        <input type="number" name="numero2">
        <br>
        <input type="submit" value="Enviar">
    </form>
    <hr>
    <h2>Resultado da Adição:</h2>
    <?php
        var_dump($_POST);
        echo"<br>";

        if (isset($_POST ['numero1'])){
            echo "Esta criado o numero1:";
        }
        echo  + $_POST['numero2'];
    ?>
</body>
</html>