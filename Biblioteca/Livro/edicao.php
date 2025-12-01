<?php
require_once ('conexao.php');
    if(isset($_POST['name']) && isset($_POST['data']) && isset($_POST['cod_auto']) && isset($_POST['cod_edi'])){
        $nome= $_POST['name'];
        $data= $_POST['data'];
        $Auto= $_POST['cod_auto'];
        $Edi= $_POST['cod_edi'];
        $IdUsuario = $_GET['id_Livro'];
    
$sql= "UPDATE livro SET Titul_Livro = '$nome', Ano_Publi_Livro = '$data', id_Autor = '$Auto', id_Editora = '$Edi' WHERE id_Livro = '$IdUsuario'";
$resultado = mysqli_query($conexao, $sql);

if($resultado){
echo "certo";
header("Location: Livro.php");
}else{
    echo"errado";
    echo mysqli_error($conexao);
}
    }
?>



<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Edita Livro</title>
</head>
<body>
<?php
    
    
    $IdUsuario = $_GET['id_Livro'];
    $sql = "SELECT * FROM livro WHERE id_Livro =$IdUsuario";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0){
    //capturando os dados da consulta    
    $linha = mysqli_fetch_assoc($resultado);

    }else{
        //header("Location: index.php");
    }
    ?>
    <a href="/Biblioteca">voltar</a><br>
    <div class="cadastro">
        <form action="edicao.php?id_Livro=<?=$IdUsuario?>" method="POST">
            <label for="name">Nome do livro:</label>
            <input type="text" name="name" id="name" value= <?=$linha['Titul_Livro']?>>
            <br>
            <label for="data">data de publicação:</label>
            <input type="date" name="data" id="data" value= <?=$linha['Ano_Publi_Livro']?>>
            <br>
            <label for="cod_auto">código do autor:</label>
            <input type="number" name="cod_auto" id="cod_auto" value= <?=$linha['id_Autor']?>>
            <br>
            <label for="cod_edi">código da editora:</label>
            <input type="number" name="cod_edi" id="cod_edi" value=<?=$linha['id_Editora']?>>
            <br>
            <input type="submit" value="editar">
            <br>
        </form>
    </div>
</body>
</html>