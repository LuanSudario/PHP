<?php
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        echo "OLA";

        if(isset($_POST['nome']) && isset($_POST['email']) && isset($_POST['senha'])){
            $nome= $_POST['nome'];
            $email= $_POST['email'];
            $senha_user= $_POST['senha'];


        
            require_once ("conexao.php");

            $sql = "INSERT INTO usuarios(nome, email, senha) VALUES ('$nome', '$email', '$senha_user')";
            $resultado = mysqli_query($conexao, $sql);

            if($resultado){
                echo"a inserção deu certo. <br>";
                header("location: index.php");
            }
            else{
                echo"Ocorreu um erro na inserção. <br>";
            }
        }


    }
    else {
        header("Location: index.php");
        exit;
    }
?>