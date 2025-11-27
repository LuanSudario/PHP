    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        $title = $_POST['name'];
        $data = $_POST['data'];
        $cod_auto = $_POST['cod_auto'];
        $cod_edi = $_POST['cod_edi'];

        if (isset($title) && !empty($title) && isset($data) && !empty($data) && isset($cod_auto) && !empty($cod_auto) && isset($cod_edi) && !empty($cod_edi)){
            $title_new = filter_input(INPUT_POST, 'nome',FILTER_SANITIZE_STRING);
            $data_new = filter_input(INPUT_POST, 'data',FILTER_VALIDATE_INT, FILTER_SANITIZE_NUMBER_INT);
            $cod_auto_new = filter_input(INPUT_POST, 'cod_auto',FILTER_VALIDATE_INT, FILTER_SANITIZE_NUMBER_INT);
            $cod_edi_new = filter_input(INPUT_POST, 'cod_edi',FILTER_VALIDATE_INT, FILTER_SANITIZE_NUMBER_INT);

            if (!empty($data_new) && !empty($cod_edi_new) &&!empty($cod_auto_new) ){
                echo 'cadastro do livro completo <br>';
                require_once ("conexao.php");

                $sql = "INSERT INTO livro(Titul_Livro, Ano_Publi_Livro, id_Autor, id_Editora) VALUES ('$title_new', '$data_new', '$cod_auto_new', '$cod_edi_new')";
                $resultado = mysqli_query($conexao, $sql);
    
                if($resultado){
                    echo"a inserção deu certo. <br> ";
                    header("location: Livro.php");
                }
                else{
                    echo"Ocorreu um erro na inserção. <br>";
                }
            }
            else{
                echo 'valores inseridos incorretamente, corriga os erros <br>';
            }
        }
        else{
            echo'insira todos os valores <br>';
        }
    } 
    ?>