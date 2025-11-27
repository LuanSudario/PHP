<?php




    $host = 'localhost';
    $usuario = 'root';
    $senha= 'usbw';
    $banco = 'db_biblioteca';

    //Conectar ao banco de dados
    $conexao = mysqli_connect($host, $usuario, $senha, $banco);

    //Verificar se a conexão foi bem-suscedida
    if(!$conexao){
    die('Erro na conexão: '. mysqli_connect_error());
    }

    mysqli_set_charset($conexao, "utf8");
    
