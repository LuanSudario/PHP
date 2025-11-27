<?php 
    if ($_SERVER["REQUEST_METHOD"]== "POST"){
        $tele = filter_input(INPUT_POST, 'tele', FILTER_SANITIZE_NUMBER_INT);

        echo $tele;
    }
?>