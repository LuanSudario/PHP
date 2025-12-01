<?php
    if(isset($_GET['id'])){
        require_once("conexao.php");

        $IdUsuario = $_GET['id'];

        $sql = "DELETE FROM aluno WHERE cod_Matricu_Aluno = $IdUsuario";
        $resultado = mysqli_query($conexao, $sql);

        if($resultado){
            echo "certo";
            header ("Location: Aluno.php");
        }else{
            echo "erro".mysqli_error($conexao);
        }
    }else{
        //header("location: index.php");
    }
    
?>