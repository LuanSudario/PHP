<?php 
    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nome = $_POST['nome'];
    $gen = $_POST['gen'];
    $sin = $_POST['sin'];
    $dia = $_POST['dia'];
    
    if (isset($nome) && !empty($nome) && isset($gen) && !empty($gen) && isset($sin) && !empty($sin) && isset($dia) && !empty($dia)){
       
            $nome_new = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
            $gen_new = filter_input(INPUT_POST, 'gen', FILTER_SANITIZE_STRING);
            $sin_new = filter_input(INPUT_POST,'sin', FILTER_SANITIZE_STRING);
            $dia_new = filter_input(INPUT_POST, 'dia', FILTER_VALIDADE_NUMBER_INT);
            if ($nome_new == TRUE && $gen_new == TRUE && $sin_new == TRUE && $dia_new == TRUE){
                echo 'validação feita com suscesso <br>';
                require_once ('conexao.php');
                $sql = "INSERT INTO aluno(Nome_Aluno, Email_Aluno, Telefo_Aluno) VALUES ('$name_new', '$email_new', '$tele_new')";
                $resultado = mysqli_query($conexao, $sql);
    
                if($resultado){
                    echo"a inserção deu certo. <br> ";
                    header("location: index.php");
                }
                else{
                    echo"Ocorreu um erro na inserção. <br>". mysqli_error($conexao);
                }
        }
        else{
            echo 'valores inseridos incorretamente, tente novamente <br>';
        }
    }
    else {
    echo 'insira valores em todos os campos do formulário para prosseguir <br>';
    }
}  
?>