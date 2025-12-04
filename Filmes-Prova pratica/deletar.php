<?php
    if(isset($_GET['idFilme'])){
        require_once("conexao.php");

        $IdUsuario = $_GET['idFilme'];

        $sql = "DELETE FROM filmes WHERE idFilme = $IdUsuario";
        $resultado = mysqli_query($conexao, $sql);

        if($resultado){
            echo "certo";
            header ("Location:index.php");
        }else{
            echo "erro".mysqli_error($conexao);
        }
    }else{
        header("location: index.php");
    }
    
?>