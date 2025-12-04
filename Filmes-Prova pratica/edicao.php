<?php
require_once ('conexao.php');
    if(isset($_POST['nome']) && isset($_POST['gen']) && isset($_POST['sin']) && isset($_POST['dia'])){
        $nome= $_POST['nome'];
        $gen= $_POST['gen'];
        $sin= $_POST['sin'];
        $dia= $_POST['dia'];
        $IdUsuario= $_GET['idFilme'];
    
$sql= "UPDATE filmes SET titulo = '$nome', genero = '$gen', sinopse = '$sin', ano_lancamento = '$dia' WHERE idFilme= '$IdUsuario'";
$resultado = mysqli_query($conexao, $sql);

if($resultado){
echo "certo";
header("Location: index.php");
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
    <title>Edita Filme</title>
</head>
<body>
<?php
    
    
    $IdUsuario = $_GET['idFilme'];
    $sql = "SELECT * FROM filmes WHERE idFilme =$IdUsuario";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0){
    //capturando os dados da consulta    
    $linha = mysqli_fetch_assoc($resultado);

    }else{
        //header("Location: index.php");
    }
    ?>
    <a href= index.php>voltar</a>
    <h1>Edição</h1>
    <div class="cadastro">
        <form action="edicao.php?idFilme=<?=$IdUsuario?>" method="POST">
            <label for="nome">Título do Filme:</label><br>
            <input type="text" name="nome" id="nome" value="<?=$linha['titulo']?>" class="simples"><br>
            <br>
            <label for="gen">Gênero do Filme:</label><br>
            <input type="text" name="gen" id="gen" value="<?=$linha['genero']?>"class="simples"><br>
            <br>
            <label for="sin">Sinopse:</label><br>
            <textarea id="sin" name="sin" rows="6" cols="50" class="grande" value="<?=$linha['sinopse']?>"></textarea><br>
            <br>
            <label for="dia">Dia de Lançamento:</label><br>
            <input type="number" name="dia" id="dia" value="<?=$linha['ano_lancamento']?>" class="simples"><br>
            <br>
            <input type="submit" value="Editar" class="Botao">
            <br>
        </form>
        