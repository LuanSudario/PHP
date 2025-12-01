<?php
    if(isset($_GET['id_Livro'])){
        require_once("conexao.php");

        $IdUsuario = $_GET['id_Livro'];

        $sql = "DELETE FROM livro WHERE id_Livro= $IdUsuario";
        $resultado = mysqli_query($conexao, $sql);

        if($resultado){
            echo "certo";
            header ("Location: Livro.php");
        }else{
            echo "erro". mysqli_error($conexao);
        }
    }else{
        //header("location: index.php");
    }
    
?>