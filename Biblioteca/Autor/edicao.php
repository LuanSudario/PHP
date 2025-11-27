<?php
require_once ('conexao.php');
    if(isset($_POST['nome']) && isset($_POST['nacio'])){
        $nome= $_POST['nome'];
        $nacio= $_POST['nacio'];
        $IdUsuario = $_GET['id_Autor'];
    
$sql= "UPDATE usuarios SET nome = '$nome', Nacio_Autor = '$nacio' WHERE id = '$IdUsuario'";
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
    <title>Edita Autor</title>
</head>
<body>
<?php
    
    
    $IdUsuario = $_GET['Autor_id'];
    $sql = "SELECT * FROM usuarios WHERE Autor_id = $IdUsuario";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0){
    //capturando os dados da consulta    
    $linha = mysqli_fetch_assoc($resultado);

    }else{
        //header("Location: index.php");
    }
    ?>
    <div class="cadastro">
    <form action="edicao.php?id=<?=$IdUsuario ?>" method="POST">
        <label for="nome">Nome do Autor:</label>
        <input type=text name="nome" id="nome" value='<?=$linha['nome'] ?>'>
        <br>
        <label for=""email">Nacionalidade do Autor:</label>
        <input type="text" name="nacio" id="nacio" value='<?=$linha['nacio'] ?>'>
        <br>
        <input type="submit" value="Editar">
    </form>
</div>
</body>
</html>