<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Livro</title>
</head>
<body>
<a href="/Biblioteca">voltar</a><br>
    <div class="cadastro">
        <form action="cadastro_Livro.php" method="POST">
            <label for="name">Nome do livro:</label>
            <input type="text" name="name" id="name">
            <br>
            <label for="data">data de publicação:</label>
            <input type="date" name="data" id="data">
            <br>
            <label for="cod_auto">código do autor:</label>
            <input type="number" name="cod_auto" id="cod_auto">
            <br>
            <label for="cod_edi">código da editora:</label>
            <input type="number" name="cod_edi" id="cod_edi">
            <br>
            <input type="submit" value="enviar">
            <br>
        </form>
    </div>
    <div class="consulta">

    <h1>Usuários Cadastrados</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Data de publicação</th>
            <th>Id do Autor</th>
            <th>id da Editora</th>
            <th>Editar</th>
            <th>Deletar</th>
        <tr>
    <?php
    require_once('conexao.php');
    $sql = "SELECT * FROM livro";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0){
        
        while ($linha = mysqli_fetch_assoc($resultado)){
            echo"<tr>";
            echo"<td>" . $linha['id_Livro']. "</td>";
            echo"<td>" . $linha['Titul_Livro']. "</td>";
            echo"<td>" . $linha['Ano_Publi_Livro']. "</td>";
            echo"<td>" . $linha['id_Autor']. "</td>";
            echo"<td>" . $linha['id_Editora']. "</td>";
            $IdUsuario = $linha['id_Livro'];
            echo"<td>" . "<a href=edicao.php?id_Livro=$IdUsuario>Editar<a/></td>";
            echo"<td>" . "<a href=deletar.php?id_Livro=$IdUsuario>Deletar<a/></td>";
            echo"<tr>";

        }
        
    }
    else{
        echo "dados não encontrados";
    }
    ?>
    </div>
</body>
</html>