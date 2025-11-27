<?php
if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $produto= filter_input(INPUT_POST,'produto', FILTER_SANITIZE_STRING);
    $preco= filter_input(INPUT_POST,'preco', FILTER_VALIDATE_FLOAT);
    $descon= filter_input(INPUT_POST,'descon', FILTER_SANITIZE_NUMBER_INT);

    if (isset($produto) && !empty($produto) && isset($preco) && !empty($preco) && isset($descon) && !empty($descon)){
        if (!is_numeric($preco) || $descon <= 100){
            $precoabs= ($preco/100)*$descon;
            echo "o valor do desconto é: ". $precoabs;  
            
    }
    else{
        echo "insira os valores corretamente <br>";
    }
}
    else {
        echo "insira os valores <br>";
    }
}
?>