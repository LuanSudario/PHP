<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>
<body>
<a href='index.php'>voltar</a>
<h1>FORMULARIO DE LOGIN</h1>
    <form action="" method="post">
        <label>Login: </label>
        <input type="text" name="login">
        <br>
        <label>Senha: </label>
        <input type="password" name="senha">
        <br>
        <input type="submit" value="Login">
    </form> 
    <hr>

    <?php
        //var_dump($_SERVER); 
        if($_SERVER['REQUEST_METHOD'] == "POST"){
            $login= $_POST['login'];
            $senha= $_POST['senha'];

            echo"<h2> Verificação de Usuário </h2>";

            if ($login == "Bruno" && $senha == "123"){
                echo"Usuário Autenticado";
                header("Location: https://spinning.fish/");
            }
            else{
                echo"Login ou senha invalida";
            }
        }
    ?>
</body>
</html>