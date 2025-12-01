<?php
    if(isset($_GET['id_Editora'])){
        require_once("conexao.php");

        $IdUsuario = $_GET['id_Editora'];

        $sql = "DELETE FROM editora WHERE id_Editora = $IdUsuario";
        $resultado = mysqli_query($conexao, $sql);

        if($resultado){
            echo "certo";
            header ("Location: Editora.php");
        }else{
            echo "erro". mysqli_error($conexao);
        }
    }else{
        //header("location: index.php");
    }
    
?>