<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $nacio = $_POST['nacio'];

    if (isset($name) && !empty($name) && isset($nacio) && !empty($nacio)){
        $name_new = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
        $nacio_new = filter_input(INPUT_POST, 'nacio', FILTER_SANITIZE_STRING);

        if (!empty($name_new) && !empty($nacio_new)){
            echo'cadastro concluido <br>';
            require_once('conexao.php');
            if (!empty($name_new) && !empty($nacio_new)){
                echo'os campos não estão vazios<br>';
                $sql = "INSERT INTO autores(Nome_Autor, Nacio_Autor) VALUES ('$name_new', '$nacio_new')";
                    $resultado = mysqli_query($conexao, $sql);
        
                    if($resultado){
                        echo"a inserção deu certo. <br> ";
                        header("location: Autor.php");
                    }
                    else{
                        echo"Ocorreu um erro na inserção. <br>". mysqli_error($conexao);
                    }
            }
        }
        else{
            echo'valores inseridos incorretamente';
        }
    }
    
    else{
        echo'insira valores em todos os campos do formulario para prosseguir <br>';
    }
}
?>