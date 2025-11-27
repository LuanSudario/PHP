<?php
require_once ('conexao.php');
    if(isset($_POST['nome']) && isset($_POST['email']) && isset($_POST['senha'])){
        $nome= $_POST['nome'];
        $email= $_POST['email'];
        $senha= $_POST['senha'];
        $IdUsuario = $_GET['id'];
    
$sql= "UPDATE usuarios SET nome = '$nome', email = '$email', senha = '$senha' WHERE id = '$IdUsuario'";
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
    <title>Banco de dados + php</title>
</head>
<body>
<?php
    
    
    $IdUsuario = $_GET['id'];
    $sql = "SELECT * FROM usuarios WHERE id = $IdUsuario";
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
        <label for="nome">Nome do usuário:</label>
        <input type=text name="nome" id="nome" value='<?=$linha['nome'] ?>'>
        <br>
        <label for=""email">Email do usuário:</label>
        <input type="email" name="email" id="email" value='<?=$linha['email'] ?>'>
        <br>
        <label for="senha">Senha do usuário:</label>
        <input type="password" name="senha" id="senha" value='<?=$linha['senha'] ?>'>
        <br>
        <input type="submit" value="Editar">
    </form>
</div>
</body>
</html>
