<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Filmes bacanas</title>
</head>
<body>
    <div class= "menu"> <h1>Green Streaming</h1> </div>
    
    <div class="cadastro">
    <h2>Cadastro de Filmes</h2>
        <form action="cadastra.php" method="POST">
            <label for="nome">Título do Filme:</label><br>
            <input type="text" name="nome" id="nome" class= "simples">
            <br>
            <label for="gen">Gênero do filme:</label><br>
            <input type="text" name="gen" id="gen" class= "simples">
            <br>
            <label for="sin">Sinopse:</label><br>
            <textarea id="sin" name="sin" rows="6" cols="50" class="grande"></textarea><br>
            <br>
            <label for="dia">Ano de Lançamento:</label><br>
            <input type="Number" name="dia" id="dia" class= "simples">
            <br>
            <input type="submit" value="Cadastrar" class= "Botao">
            <br>
        </form>
    </div>
    <div class="consulta">

    <h1>Filmes Cadastrados</h1>
    <table>
        <tr>
            <th>Título</th>
            <th>Genero</th>
            <th>Sinopse</th>
            <th>Ano de Lancamento</th>
            <th>Editar</th>
            <th>Deletar</th>
        <tr>
    <?php
    require_once('conexao.php');
    $sql = "SELECT * FROM filmes";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0){
        
        while ($linha = mysqli_fetch_assoc($resultado)){
            echo"<tr>";
            echo"<td>" . $linha['titulo']. "</td>";
            echo"<td>" . $linha['genero']. "</td>";
            echo"<td>" . $linha['sinopse']. "</td>";
            echo"<td>" . $linha['ano_lancamento']. "</td>";
            $IdUsuario = $linha['idFilme'];
            echo"<td>" . "<a href=edicao.php?idFilme=$IdUsuario>Editar<a/></td>";
            echo"<td>" . "<a href=deletar.php?idFilme=$IdUsuario>Deletar<a/></td>";
            echo"</tr>";

        }
        
    }
    else{
        echo "dados não encontrados";
    }
    ?>
    </div>
</body>
</html>