<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $sede = $_POST['sede'];


    if (isset($name) && !empty($name) && isset($sede) && !empty($sede)){
        $name_new = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
        $sede_new = filter_input(INPUT_POST, 'sede', FILTER_SANITIZE_STRING);
        
        require_once('conexao.php');
        if (!empty($name_new) && !empty($sede_new)){
            echo'os campos não estão vazios<br>';
            $sql = "INSERT INTO editora(Nome_Editora, Sede_Editora) VALUES ('$name_new', '$sede_new')";
                $resultado = mysqli_query($conexao, $sql);
    
                if($resultado){
                    echo"a inserção deu certo. <br> ";
                    header("location: Editora.php");
                }
                else{
                    echo"Ocorreu um erro na inserção. <br>". mysqli_error($conexao);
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