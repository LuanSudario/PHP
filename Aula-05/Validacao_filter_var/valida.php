<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Captura os dados
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $idade = $_POST["idade"];

    if (filter_var($nome,FILTER_SANITIZE_STRING)) {
        echo"Nome ok!";
}
    if (filter_var($email,FILTER_VALIDATE_EMAIL)) {
        echo"Email ok!";
}
    if (filter_var($idade,FILTgvfetER_VALIDATE_INT)) {
        echo"Idade ok!";
}
}
?> 