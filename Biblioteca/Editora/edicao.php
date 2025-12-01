<?php
require_once ('conexao.php');
    if(isset($_POST['name']) && isset($_POST['sede'])){
        $nome= $_POST['name'];
        $sede= $_POST['sede'];
        $IdUsuario = $_GET['id_Editora'];
        echo   var_dump($IdUsuario);
$sql= "UPDATE editora SET Nome_Editora = '$nome', Sede_Editora = '$sede' WHERE id_Editora = '$IdUsuario'";
$resultado = mysqli_query($conexao, $sql);

if($resultado){
echo "certo";
header("Location: editora.php");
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
    <title>Edita Editora</title>
</head>
<body>
<?php
    
    
    $IdUsuario = $_GET['id_Editora'];
    $sql = "SELECT * FROM editora WHERE id_Editora = $IdUsuario";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0){
    //capturando os dados da consulta    
    $linha = mysqli_fetch_assoc($resultado);

    }else{
        header("Location: Editora.php");
    }
    ?>
    <div class="cadastro">
<a href="/Biblioteca">voltar</a><br>
    <form action="edicao.php?id_Editora=<?=$IdUsuario ?>" method="POST">
        <label for="name">nome da editora:</label>
        <input type="text" id="name" name="name" value= "<?=$linha['Nome_Editora']?>">
        <br>
        <label for="sede">Sede da editora:</label>
        <input type="text" id="sede" name="sede" value= "<?=$linha['Sede_Editora']?>">
        <br>
        <input type="submit" value="Editar">
        <br>
</div>
    </form>
</body>
</html>