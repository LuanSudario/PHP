<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href= "style.css">
    <title>Aluno</title>
</head>
<body>
<div class='cadastro'>
    <a href="/Biblioteca">voltar</a><br>
    <form action="cadastro_aluno.php" method="POST">
        <label for="name">nome do aluno:</label>
        <input type="text" id="name" name="name">
        <br>
        <label for="email">email do aluno:</label>
        <input type="text" id="email" name="email">
        <br>
        <label for="tele">telefone do aluno:</label>
        <input type="text" id="tele" name="tele">
        <br>
        <input type="submit" value="Enviar">
        <br>
    </form>
</div>
<div class="consulta">
<h1>Usuários Cadastrados</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome do Aluno</th>
            <th>email do aluno</th>
            <th>telefone do aluno</th>
            <th>Editar</th>
            <th>Deletar</th>
        <tr>
        <?php
    require_once('conexao.php');
    $sql = "SELECT * FROM aluno";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0){
        
        while ($linha = mysqli_fetch_assoc($resultado)){
            echo"<tr>";
            echo"<td>" . $linha['cod_Matricu_Aluno']. "</td>";
            echo"<td>" . $linha['Nome_Aluno']. "</td>";
            echo"<td>" . $linha['Email_Aluno']. "</td>";
            echo"<td>" . $linha['Telefo_Aluno']. "</td>";
            $IdUsuario = $linha['cod_Matricu_Aluno'];
            echo"<td>" . "<a href='edicao.php?id=$IdUsuario'>Editar - </a></td>";
            echo"<td>" . "<a href='deletar.php?id=$IdUsuario'>Deletar </a></td>";
            echo"<tr>";

        }
        
    }
    else{
        echo "dados não encontrados";
    }
    ?>
    </table>
</div>
</body>
</html>