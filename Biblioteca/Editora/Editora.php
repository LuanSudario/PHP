<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel=stylesheet href="style.css">
    <title>Editora</title>
</head>
<body>
<div class="cadastro">
<a href="/Biblioteca">voltar</a><br>
    <form action="cadastro_Editora.php" method="POST">
        <label for="name">nome da editora:</label>
        <input type="text" id="name" name="name">
        <br>
        <label for="sede">Sede da editora:</label>
        <input type="text" id="sede" name="sede">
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
            <th>Nome da editora</th>
            <th>Sede Editora</th>
            <th>Editar</th>
            <th>Deletar</th>
        <tr>
        <?php
    require_once('conexao.php');
    $sql = "SELECT * FROM editora";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0){
        
        while ($linha = mysqli_fetch_assoc($resultado)){
            echo"<tr>";
            echo"<td>" . $linha['id_Editora']. "</td>";
            echo"<td>" . $linha['Nome_Editora']. "</td>";
            echo"<td>" . $linha['Sede_Editora']. "</td>";
            
            $IdUsuario = $linha['id_Editora'];
            echo "<td>" . "<a href=edicao.php?id_Editora=$IdUsuario>Editar" . "</a></td>";
            echo "<td>" . "<a href=deletar.php?id_Editora=$IdUsuario>Deletar" . "</a></td>";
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