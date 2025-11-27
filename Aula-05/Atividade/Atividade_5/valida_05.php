<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $usuario = filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_STRING);
        $senha = filter_input(INPUT_POST, 'senha',FILTER_SANITIZE_STRING);
        if(isset($usuario) && !empty($usuario) && isset ($senha) && !empty($senha)){
            $usariolen = strlen($_POST['usuario']);
            $senhalen = strlen($_POST['senha']);
            if($usariolen < 5 || $senhalen < 8) {
                echo "login invalido, caracteres insuficientes <br>";
            }
            else{
                echo "login válido! boas vindas  ". $usuario. "! <br>";
            }
        }
        else{
            echo"não deixe valores vazios >:(<br>";
        }

        
    }
?>