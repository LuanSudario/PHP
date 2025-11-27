<?php 
    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nome = $_POST['name'];
    $email = $_POST['email'];
    $tele = $_POST['tele'];
    
    if (isset($nome) && !empty($nome) && isset($email) && !empty($email) && isset($tele) && !empty($tele)){
       
            $name_new = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            $email_new = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $tele_new = filter_input(INPUT_POST,'tele', FILTER_SANITIZE_NUMBER_INT);
            if ($email_new == TRUE && $tele_new == TRUE){
                echo 'validação feita com suscesso <br>';
                require_once ('conexao.php');
                $sql = "INSERT INTO aluno(Nome_Aluno, Email_Aluno, Telefo_Aluno) VALUES ('$name_new', '$email_new', '$tele_new')";
                $resultado = mysqli_query($conexao, $sql);
    
                if($resultado){
                    echo"a inserção deu certo. <br> ";
                    header("location: Aluno.php");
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