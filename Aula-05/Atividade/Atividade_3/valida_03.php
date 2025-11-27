<?php
    if (!filter_input(INPUT_POST, 'url', FILTER_VALIDATE_URL)){
        echo"URL inválido, verifique o forato <br>";

    }
    else{
         $site = filter_input(INPUT_POST, 'url', FILTER_VALIDATE_URL);
        echo"Site Válido:";
        echo"<a href=". $site.">".$site."</a>";

    }
?>