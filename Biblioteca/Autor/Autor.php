<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Autor</title>
</head>
<body>
<a href="/Biblioteca">voltar</a><br>
<div class="cadastro">
<form action="cadastro_Autor.php" method="post">
        <label for="name">nome do autor:</label>
        <input type="text" id="name" name="name"><br>

        <label for="nacio">nacionalidade do autor:</label>
        <input type="text" id="nacio" name="nacio"><br>

        <input type="submit" value="Enviar"><br>
    </form>
</div>
<div class="consulta">
<h1>Usuários Cadastrados</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome do Autor</th>
            <th>Nacionalidade</th>
            <th>Editar</th>
            <th>Deletar</th>
        <tr>
        <?php
    require_once('conexao.php');
    $sql = "SELECT * FROM autores";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0){
        
        while ($linha = mysqli_fetch_assoc($resultado)){
            echo"<tr>";
            echo"<td>" . $linha['id_Autor']. "</td>";
            echo"<td>" . $linha['Nome_Autor']. "</td>";
            echo"<td>" . $linha['Nacio_Autor']. "</td>";
            $IdUsuario = $linha['id_Autor'];
            echo"<td>" . "<a href='edicao.php?id_Autor=$IdUsuario'>Editar - </a></td>";
            echo"<td>" . "<a href='deletar.php?id_Autor=$IdUsuario'>Deletar </a></td>";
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