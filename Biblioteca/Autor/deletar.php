<?php
    if(isset($_GET['id_Autor'])){
        require_once("conexao.php");

        $IdUsuario = $_GET['id_Autor'];

        $sql = "DELETE FROM autores WHERE id_Autor = $IdUsuario";
        $resultado = mysqli_query($conexao, $sql);

        if($resultado){
            echo "certo";
            header ("Location: Autor.php");
        }else{
            echo "erro". mysqli_error($conexao);
        }
    }else{
        //header("location: index.php");
    }
    
?>