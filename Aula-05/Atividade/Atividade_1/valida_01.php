<?php
    if ($_SERVER['REQUEST_METHOD']=='POST'){
        if (filter_input(INPUT_POST, 'name',FILTER_SANITIZE_STRING)){
                echo "nome válido <br>";
                
            }
        else{
            echo "nome inválido <br>";
        }
        if (filter_input(INPUT_POST,'email', FILTER_VALIDATE_EMAIL)){
            echo "email válido <br>";
            
        }
        else{
            echo "email inválido<br>";
        }
        if (!filter_input(INPUT_POST, 'name',FILTER_SANITIZE_STRING) || !filter_input(INPUT_POST,'email', FILTER_VALIDATE_EMAIL) == FALSE){
            echo "Boas-vindas". $_POST['name']. "! <br>";
        }
        else{
            echo "Registro inválido <br>";
        }
    }
?>