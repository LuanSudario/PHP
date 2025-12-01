<?php
require_once ('conexao.php');
    if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['tele'])){
        echo "oi";
        $nome= $_POST['name'];
        $email= $_POST['email'];
        $tele= $_POST['tele'];
        $IdUsuario = $_GET['id'];
    
$sql= "UPDATE aluno SET Nome_Aluno = '$nome', Email_Aluno = '$email', Telefo_Aluno = '$tele' WHERE cod_Matricu_Aluno= '$IdUsuario'";
$resultado = mysqli_query($conexao, $sql);

if($resultado){
echo "certo";
header("Location: Aluno.php");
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
    <title>Edita Aluno</title>
</head>
<body>
<?php
    
    
    $IdUsuario = $_GET['id'];
    $sql = "SELECT * FROM aluno WHERE cod_Matricu_Aluno =$IdUsuario";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0){
    //capturando os dados da consulta    
    $linha = mysqli_fetch_assoc($resultado);

    }else{
        //header("Location: index.php");
    }
    ?>
    <div class="cadastro">
        <?php echo var_dump($_POST); ?>
    <form action="edicao.php?id=<?=$IdUsuario ?>" method="POST">
        <label for="nome">Nome do Aluno:</label>
        <input type=text name="name" id="name" value='<?=$linha['Nome_Aluno'] ?>'>
        <br>
        <label for="email">Email do Aluno:</label>
        <input type="email" name="email" id="email" value='<?=$linha['Email_Aluno'] ?>'>
        <br>
        <label for="tele">Telefone do Aluno:</label>
        <input type="text" name="tele" id="tele" value='<?=$linha['Telefo_Aluno']; ?>'>
        <br>
        <input type="submit" value="Editar">
    </form>
</div>
</body>
</html>
