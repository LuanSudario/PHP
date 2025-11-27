<?php
    if (filter_input(INPUT_POST, 'idade',FILTER_VALIDATE_INT) >= 18){
        echo "idade válida";
    }
    else{
        echo "apenas maiores de idade podem prosseguir";
    }
?>