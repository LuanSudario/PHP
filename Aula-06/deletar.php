<?php
    if(isset($_GET['id'])){
        require_once("conexao.php");

        $IdUsuario = $_GET['id'];

        $sql = "DELETE FROM usuarios WHERE id = $IdUsuario";
        $resultado = mysqli_query($conexao, $sql);

        if($resultado){
            echo "certo";
            header ("Location: index.php");
        }else{
            echo "erro".msqli_error($conexao);
        }
    }else{
        //header("location: index.php");
    }
    
?>